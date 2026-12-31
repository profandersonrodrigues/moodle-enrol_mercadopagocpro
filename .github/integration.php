<?php
// Disposable Moodle CLI only. No HTTP requests to the payment provider.
use enrol_mercadopagocpro\local\{transaction, instance_settings, webhook_handler, payment_processor, status, sdk};
use enrol_mercadopagocpro\tests\fixtures\mock_http_client;
use MercadoPago\MercadoPagoConfig;
use MercadoPago\Net\{MPRequest, MPResponse};

if (PHP_SAPI !== 'cli' || !getenv('MP_TEST_ROOT')) {
    exit(1);
}
define('CLI_SCRIPT', true);
require getenv('MP_TEST_ROOT') . '/config.php';
require_once $CFG->dirroot . '/course/lib.php';
require_once $CFG->dirroot . '/user/lib.php';

function check_it($ok, string $message): void {
    if (!$ok) {
        throw new RuntimeException($message);
    }
}
check_it($CFG->prefix === 'mpit_' && $CFG->dbhost === '127.0.0.1' && !empty($CFG->noemailever), 'Wrong test site');
\core\session\manager::set_user(get_admin());
$plugin = 'enrol_mercadopagocpro';
unset($CFG->enrol_mercadopagocpro);
foreach (['ACCESS_TOKEN', 'PUBLIC_KEY', 'WEBHOOK_SECRET'] as $key) {
    putenv('MERCADOPAGOCPRO_' . $key);
    unset($_ENV['MERCADOPAGOCPRO_' . $key], $_SERVER['MERCADOPAGOCPRO_' . $key]);
}
sdk::register();
require_once $CFG->dirroot . '/enrol/mercadopagocpro/tests/fixtures/mock_http_client.php';
$http = new mock_http_client();
MercadoPagoConfig::setHttpClient($http);
$file = $CFG->dataroot . '/before.json';
$logtable = webhook_handler::LOG_TABLE;
$version = (int)get_config($plugin, 'version');
$hasfield = $DB->get_manager()->field_exists(new xmldb_table($logtable), new xmldb_field('enrolid'));

function purchase(int $enrolid): stdClass {
    global $DB;
    $name = 'buyer' . bin2hex(random_bytes(6));
    $userid = user_create_user((object)['username' => $name, 'email' => $name . '@example.invalid',
        'firstname' => 'Test', 'lastname' => $name, 'auth' => 'nologin', 'confirmed' => 1], false);
    $instance = $DB->get_record('enrol', ['id' => $enrolid], '*', MUST_EXIST);
    return transaction::create($instance, (object)['id' => $userid], instance_settings::from_instance($instance));
}

function snapshot(): array {
    global $DB;
    $rows = [];
    foreach ([transaction::TABLE, webhook_handler::LOG_TABLE, 'user_enrolments', 'role_assignments'] as $table) {
        foreach ($DB->get_records($table, [], 'id') as $record) {
            if ($table === webhook_handler::LOG_TABLE && property_exists($record, 'enrolid')) {
                check_it($record->enrolid === null, 'Legacy webhook assigned to an instance');
                unset($record->enrolid);
            }
            $rows[$table][] = (array)$record;
        }
    }
    return $rows;
}

if ($argv[1] === 'seed') {
    check_it($version === 2026091800 && !$hasfield && !file_exists($file), 'Expected fresh old schema');
    set_config('enrol_plugins_enabled', $CFG->enrol_plugins_enabled . ',mercadopagocpro');
    foreach (['accesstoken' => 'TEST-ACCESS-TOKEN', 'publickey' => 'TEST-PUBLIC-KEY',
            'webhooksecret' => 'TEST-WEBHOOK-SECRET', 'environment' => 'production',
            'requiresignature' => 1, 'deferwebhooks' => 0, 'currency' => 'BRL'] as $key => $value) {
        set_config($key, $value, $plugin);
    }
    $instances = [];
    foreach (['A', 'B'] as $name) {
        $course = create_course((object)['category' => 1, 'shortname' => 'MP' . $name, 'fullname' => 'MP ' . $name]);
        $instances[] = enrol_get_plugin('mercadopagocpro')->add_instance($course, [
            'status' => ENROL_INSTANCE_ENABLED, 'cost' => 100, 'currency' => 'BRL',
            'roleid' => $DB->get_field('role', 'id', ['shortname' => 'student'], MUST_EXIST),
        ]);
    }
    $active = purchase($instances[0]);
    $waiting = purchase($instances[1]);
    $http->push_payment(['id' => 91001, 'currency_id' => 'BRL', 'external_reference' => $active->externalreference]);
    (new payment_processor())->process_payment('91001', $active);
    check_it(transaction::get($active->id)->enrolmentstate === status::ENROLMENT_ACTIVE, 'Legacy enrolment missing');
    foreach ([91001 => $active->id, 91002 => $waiting->id, 91003 => null] as $id => $txn) {
        $DB->insert_record($logtable, ['type' => 'payment', 'dataid' => $id, 'txnid' => $txn,
            'processed' => (int)($id === 91001), 'signaturestatus' => 'valid', 'httpstatus' => 200,
            'nextretry' => $id === 91001 ? null : time(), 'timecreated' => time(), 'payload' => '{"test":true}']);
    }
    file_put_contents($file, json_encode([$instances, snapshot()], JSON_THROW_ON_ERROR));
    echo "PASS seed $version\n";
    exit;
}

// Compare the installed database version with the candidate, independently of the legacy fixture.
$expectedversion = (static function(): int {
    $plugin = new stdClass();
    require __DIR__ . '/../version.php';
    return (int)$plugin->version;
})();
check_it($version === $expectedversion && $version > 2026091800 && $hasfield,
    "Upgrade missing: expected $expectedversion, found $version, enrolid field " . (int)$hasfield);
if ($argv[1] === 'restored') {
    check_it($CFG->dbname === 'mp_restore', 'Expected a separate restored database');
    $transactions = $DB->get_records(transaction::TABLE, [], 'id');
    $logs = $DB->get_records($logtable, [], 'id');
    check_it(count($transactions) > 0 && count($logs) >= count($transactions), 'Missing restored purchases');
    foreach ($transactions as $txn) {
        check_it($txn->enrolmentstate === status::ENROLMENT_ACTIVE && $txn->status === status::APPROVED &&
            transaction::get_by_payment_id($txn->paymentid)->id == $txn->id &&
            is_enrolled(context_course::instance($txn->courseid), $txn->userid, '', true),
            "Restored payment or access missing for transaction $txn->id");
    }
    $records = [$transactions, $logs, $DB->get_records('user_enrolments', [], 'id')];
    echo 'PASS restored ' . count($transactions) . ' payments, ' . count($logs) . ' webhooks, ' .
        count($records[2]) . ' enrolments: ' . hash('sha256', json_encode($records, JSON_THROW_ON_ERROR)) . PHP_EOL;
    exit;
}
[$instances, $before] = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
if ($argv[1] === 'tasks') {
    check_it($CFG->dbname === 'mp_restore' && enrol_is_enabled('mercadopagocpro'), 'Expected restored plugin');
    $txn = purchase($instances[0]);
    $context = context_course::instance($txn->courseid);
    $paymentid = 2000000 + $txn->id;
    $logid = $DB->insert_record($logtable, ['type' => 'payment', 'dataid' => $paymentid,
        'enrolid' => $txn->enrolid, 'signaturestatus' => 'valid', 'nextretry' => time(), 'timecreated' => time()]);
    $http->push_payment(['id' => $paymentid, 'currency_id' => 'BRL', 'external_reference' => $txn->externalreference]);
    foreach (['retry_webhooks', 'reconcile_payments', 'process_expirations', 'cleanup_records'] as $name) {
        $task = \core\task\manager::get_scheduled_task('\\enrol_mercadopagocpro\\task\\' . $name);
        check_it($task && !$task->get_disabled(), "Inactive task $name");
        $task->execute();
    }
    $log = $DB->get_record($logtable, ['id' => $logid], '*', MUST_EXIST);
    check_it($log->processed && $log->txnid == $txn->id && count($http->requests) === 1 &&
        is_enrolled($context, $txn->userid, '', true), 'Deferred enrolment failed');
    foreach (['config', 'manage', 'reconcile', 'viewtransactions'] as $permission) {
        $capability = 'enrol/mercadopagocpro:' . $permission;
        check_it(get_capability_info($capability) && !has_capability($capability, $context, $txn->userid),
            "Unexpected student permission $capability");
    }
    echo "PASS four tasks, deferred enrolment, student permissions\n";
    exit;
}
if ($argv[1] === 'verify') {
    check_it($before === snapshot(), 'Data changed during upgrade');
    echo 'PASS preserved ' . json_encode(array_map('count', $before)) . PHP_EOL;
    $handler = new webhook_handler();
    $orphan = $DB->get_record($logtable, ['dataid' => '91003'], '*', MUST_EXIST);
    $result = $handler->retry($orphan);
    check_it(!$result->is_handled() && !$http->requests && $DB->count_records('user_enrolments') === 1,
        'Unbound legacy webhook granted access or called API');
    $bound = $DB->get_record($logtable, ['dataid' => '91002'], '*', MUST_EXIST);
    $txn = transaction::get($bound->txnid);
    $http->push_payment(['id' => 91002, 'currency_id' => 'BRL', 'external_reference' => $txn->externalreference]);
    check_it($handler->retry($bound)->is_handled() &&
        is_enrolled(context_course::instance($txn->courseid), $txn->userid, '', true), 'Bound retry failed');
    echo "PASS legacy retries\n";
    exit;
}

if ($argv[1] === 'worker') {
    [, , $gate, $slot, $txnid, $id] = $argv;
    $txn = transaction::get((int)$txnid);
    $client = new class($gate, $slot) extends mock_http_client {
        public function __construct(private string $gate, private int $slot) {
        }

        public function send(MPRequest $request): MPResponse {
            // Both PHP processes must reach the SDK before either receives its payment.
            file_put_contents($this->gate . $this->slot, getmypid());
            $deadline = microtime(true) + 15;
            while (!file_exists($this->gate . (1 - $this->slot))) {
                check_it(microtime(true) < $deadline, 'Concurrent payment barrier timed out');
                usleep(10000);
            }
            return parent::send($request);
        }
    };
    $client->push_payment(['id' => (int)$id, 'currency_id' => 'BRL', 'external_reference' => $txn->externalreference]);
    MercadoPagoConfig::setHttpClient($client);
    $rid = 'req-' . $id . '-' . $slot;
    $ts = time();
    $mac = hash_hmac('sha256', "id:$id;request-id:$rid;ts:$ts;", 'TEST-WEBHOOK-SECRET');
    $response = (new webhook_handler())->handle(['enrolid' => $txn->enrolid, 'type' => 'payment', 'data.id' => $id],
        ['x-request-id' => $rid, 'x-signature' => "ts=$ts,v1=$mac"],
        json_encode(['type' => 'payment', 'action' => $slot ? 'payment.updated' : 'payment.created',
            'data' => ['id' => $id]]), '10.0.0.' . (1 + $slot));
    check_it($response['status'] === 200 && count($client->requests) === 1, 'Webhook failed ' . $rid);
    exit;
}

check_it($argv[1] === 'parallel', 'Unknown task');
foreach (['same', 'different', 'duplicate'] as $case) {
    $a = purchase($instances[0]);
    $b = $case === 'duplicate' ? $a : purchase($instances[(int)($case === 'different')]);
    $gate = $CFG->dataroot . '/gate-' . bin2hex(random_bytes(8));
    $start = $DB->count_records('user_enrolments');
    $workers = [];
    foreach ([$a, $b] as $slot => $txn) {
        $id = 1000000 + $txn->id;
        $workers[] = proc_open([PHP_BINARY, __FILE__, 'worker', $gate, $slot, $txn->id, $id], [], $pipes);
    }
    $codes = array_map('proc_close', $workers);
    check_it($codes === [0, 0] && file_exists($gate . '0') && file_exists($gate . '1'), "Workers failed $case");
    $pids = [file_get_contents($gate . '0'), file_get_contents($gate . '1')];
    check_it($pids[0] !== $pids[1], 'Same process');
    foreach ([$a, $b] as $slot => $txn) {
        $id = 1000000 + $txn->id;
        $audit = $DB->get_record($logtable, ['requestid' => "req-$id-$slot"], '*', MUST_EXIST);
        check_it($audit->signaturestatus === 'valid' && $audit->processed && $audit->txnid == $txn->id &&
            $audit->enrolid == $txn->enrolid && !$audit->nextretry, "Audit mismatch $case");
        $stored = transaction::get($txn->id);
        check_it($stored->paymentid == $id && $stored->status === status::APPROVED &&
            $stored->enrolmentstate === status::ENROLMENT_ACTIVE, "Payment mismatch $case");
        check_it($DB->count_records('user_enrolments', ['userid' => $txn->userid]) === 1 &&
            $DB->record_exists('user_enrolments', ['userid' => $txn->userid, 'enrolid' => $txn->enrolid,
                'status' => ENROL_USER_ACTIVE]), "Unexpected access $case");
    }
    check_it($DB->count_records('user_enrolments') === $start + ($case === 'duplicate' ? 1 : 2), 'Wrong count');
    echo "PASS $case PIDs " . implode(', ', $pids) . PHP_EOL;
}
