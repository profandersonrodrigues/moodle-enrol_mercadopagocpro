<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle. If not, see <http://www.gnu.org/licenses/>.

namespace enrol_mercadopagocpro;

use enrol_mercadopagocpro\local\instance_settings;
use enrol_mercadopagocpro\local\status;
use enrol_mercadopagocpro\local\transaction;
use enrol_mercadopagocpro\local\webhook_handler;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/enrol/mercadopagocpro/tests/helper_trait.php');

/**
 * Regression tests: transaction identity must come from an API payment reference.
 *
 * @package enrol_mercadopagocpro
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\enrol_mercadopagocpro\local\webhook_handler::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\enrol_mercadopagocpro\local\payment_processor::class)]
final class webhook_binding_test extends \advanced_testcase {
    use helper_trait;

    /**
     * @param array $fields Instance overrides.
     * @return array{0:\stdClass,1:\stdClass,2:\stdClass,3:\stdClass}
     */
    private function prepare_purchase(array $fields = []): array {
        $this->setup_plugin();
        [$course, $instance] = $this->create_course_with_instance($fields);
        $buyer = $this->getDataGenerator()->create_user();
        $txn = transaction::create($instance, $buyer, instance_settings::from_instance($instance));
        return [$course, $instance, $buyer, $txn];
    }

    /**
     * Send a signed, API-backed notification for a particular instance.
     *
     * @param string $dataid
     * @param \stdClass $instance
     * @param string $type
     * @param array $event Additional event fields.
     * @return array
     */
    private function notify(string $dataid, \stdClass $instance, string $type = 'payment', array $event = []): array {
        $requestid = 'req-binding-' . $dataid;
        $query = ['enrolid' => $instance->id];
        if ($type === 'payment') {
            $query['type'] = 'payment';
            $query['data.id'] = $dataid;
        } else {
            $query['topic'] = 'merchant_order';
            $query['id'] = $dataid;
        }
        return (new webhook_handler())->handle(
            $query,
            [
                'x-request-id' => $requestid,
                'x-signature' => $this->build_signature($dataid, $requestid, 'TEST-WEBHOOK-SECRET'),
            ],
            json_encode(['type' => $type, 'data' => ['id' => $dataid]] + $event),
            '10.0.0.71'
        );
    }

    /**
     * The older pending transaction owns the approved payment, not the newest one.
     *
     * @return void
     */
    public function test_simultaneous_buyers_do_not_get_swapped(): void {
        [$course, $instance, $buyer, $older] = $this->prepare_purchase();
        $newerbuyer = $this->getDataGenerator()->create_user();
        $newer = transaction::create($instance, $newerbuyer, instance_settings::from_instance($instance));
        $this->mpclient->push_payment(['id' => 1122334456, 'external_reference' => $older->externalreference]);

        $this->assertSame(200, $this->notify('1122334456', $instance)['status']);
        $this->assertSame(status::ENROLMENT_ACTIVE, transaction::get((int)$older->id)->enrolmentstate);
        $this->assertSame(status::LOCAL_CREATED, transaction::get((int)$newer->id)->status);
        $context = \context_course::instance($course->id);
        $this->assertTrue(is_enrolled($context, $buyer, '', true));
        $this->assertFalse(is_enrolled($context, $newerbuyer, '', true));
    }

    /**
     * A valid payment for some other purchase cannot grant enrolment.
     *
     * @return void
     */
    public function test_unrelated_external_reference_is_ignored(): void {
        [$course, $instance, $buyer, $txn] = $this->prepare_purchase();
        $this->mpclient->push_payment(['id' => 1122334457, 'external_reference' => 'unrelated-valid-payment']);
        $this->assertSame(200, $this->notify('1122334457', $instance)['status']);
        $this->assertSame(status::LOCAL_CREATED, transaction::get((int)$txn->id)->status);
        $this->assertFalse(is_enrolled(\context_course::instance($course->id), $buyer, '', true));
    }

    /**
     * A webhook configured for course A cannot activate a payment for course B.
     *
     * @return void
     */
    public function test_cross_instance_payment_is_ignored(): void {
        [$course, $instance, $buyer, $txn] = $this->prepare_purchase();
        [$othercourse, $otherinstance] = $this->create_course_with_instance();
        $otherbuyer = $this->getDataGenerator()->create_user();
        $othertxn = transaction::create(
            $otherinstance,
            $otherbuyer,
            instance_settings::from_instance($otherinstance)
        );
        $this->mpclient->push_payment(['id' => 1122334458, 'external_reference' => $othertxn->externalreference]);
        $this->assertSame(200, $this->notify('1122334458', $instance)['status']);
        $this->assertSame(status::LOCAL_CREATED, transaction::get((int)$othertxn->id)->status);
        $this->assertFalse(is_enrolled(\context_course::instance($othercourse->id), $otherbuyer, '', true));
    }

    /**
     * Deferred webhooks retain the enrolment instance until the API lookup runs.
     *
     * @return void
     */
    public function test_deferred_notification_finds_unbound_payment(): void {
        global $DB;

        [$course, $instance, $buyer, $txn] = $this->prepare_purchase();
        set_config('deferwebhooks', 1, 'enrol_mercadopagocpro');
        $this->assertSame(200, $this->notify('1122334459', $instance)['status']);
        $log = $DB->get_record(webhook_handler::LOG_TABLE, ['dataid' => '1122334459'], '*', MUST_EXIST);
        $this->assertEquals($instance->id, $log->enrolid);
        $this->assertEmpty($log->txnid);
        $this->assertSame(status::LOCAL_CREATED, transaction::get((int)$txn->id)->status);

        $this->mpclient->push_payment(['id' => 1122334459, 'external_reference' => $txn->externalreference]);
        $result = (new webhook_handler())->retry($log);
        $this->assertTrue($result->is_handled());
        $this->assertSame(status::ENROLMENT_ACTIVE, transaction::get((int)$txn->id)->enrolmentstate);
    }

    /**
     * Merchant-order notifications resolve payments without guessing pending buyers.
     *
     * @return void
     */
    public function test_unbound_merchant_order_uses_payment_reference(): void {
        [$course, $instance, $buyer, $older] = $this->prepare_purchase();
        $newerbuyer = $this->getDataGenerator()->create_user();
        $newer = transaction::create($instance, $newerbuyer, instance_settings::from_instance($instance));

        $this->mpclient->push(['id' => 99887777, 'payments' => [['id' => 1122334460, 'status' => 'approved']]]);
        $this->mpclient->push_payment(['id' => 1122334460, 'external_reference' => $older->externalreference]);
        $this->assertSame(200, $this->notify('99887777', $instance, 'merchant_order')['status']);
        $this->assertSame(status::ENROLMENT_ACTIVE, transaction::get((int)$older->id)->enrolmentstate);
        $this->assertSame(status::LOCAL_CREATED, transaction::get((int)$newer->id)->status);
    }

    /** An underpayment must not grant access, even when signed and approved. */
    public function test_brl_underpayment_then_exact_amount(): void {
        [$course, $instance, $buyer, $txn] = $this->prepare_purchase(['currency' => 'BRL']);
        $context = \context_course::instance($course->id);
        foreach ([1122334461 => 99.99, 1122334462 => 100.00] as $id => $amount) {
            $this->mpclient->push_payment([
                'id' => $id,
                'transaction_amount' => $amount,
                'currency_id' => 'BRL',
                'external_reference' => $txn->externalreference,
            ]);
            $this->assertSame(200, $this->notify((string)$id, $instance)['status']);
            $this->assertSame($amount === 100.00, is_enrolled($context, $buyer, '', true));
        }
    }

    /** A signed rejection and a repeated delivery never activate the buyer. */
    public function test_signed_rejection_redelivery(): void {
        [$course, $instance, $buyer, $txn] = $this->prepare_purchase(['currency' => 'BRL']);
        foreach ([1, 2] as $event) {
            $this->mpclient->push_payment(['id' => 1122334499, 'currency_id' => 'BRL',
                'external_reference' => $txn->externalreference, 'status' => 'rejected',
                'status_detail' => 'cc_rejected_insufficient_amount']);
            $this->assertSame(200, $this->notify('1122334499', $instance, 'payment', ['id' => $event])['status']);
            $this->assertSame(status::REJECTED, transaction::get($txn->id)->status);
            $this->assertFalse(is_enrolled(\context_course::instance($course->id), $buyer, '', true));
        }
        $this->assertCount(1, $this->messagesink->get_messages_by_component_and_type('enrol_mercadopagocpro', 'payment_failed'));
    }

    public function test_api_identity_must_match_lookup(): void {
        [$course, $instance, $buyer, $txn] = $this->prepare_purchase();
        $this->mpclient->push_payment(['id' => 123, 'external_reference' => $txn->externalreference]);
        $this->assertSame(200, $this->notify('1122334488', $instance)['status']);
        $this->assertSame(status::LOCAL_CREATED, transaction::get($txn->id)->status);
        $this->assertFalse(is_enrolled(\context_course::instance($course->id), $buyer, '', true));
    }

    /** A pending attempt must not hide a later approved payment. */
    public function test_merchant_order_pending_then_approved(): void {
        [$course, $instance, $buyer, $txn] = $this->prepare_purchase();
        $attempts = [['id' => 1122334463, 'status' => 'pending'], ['id' => 1122334464, 'status' => 'approved']];
        foreach ([$attempts, array_reverse($attempts)] as $order) {
            $this->mpclient->push(['id' => 99887766, 'payments' => $order]);
            $this->mpclient->push_payment($attempts[1] + ['external_reference' => $txn->externalreference]);
            $this->assertSame(200, $this->notify('99887766', $instance, 'merchant_order')['status']);
            $this->assertStringContainsString('/payments/1122334464', $this->mpclient->last_uri());
            $this->assertTrue(is_enrolled(\context_course::instance($course->id), $buyer, '', true));
            $this->assertSame('1122334464', (string)transaction::get((int)$txn->id)->paymentid);
        }
    }

    /** The order summary alone cannot grant access. */
    public function test_order_approval_requires_payment_confirmation(): void {
        [$course, $instance, $buyer, $txn] = $this->prepare_purchase();
        $this->mpclient->push(['id' => 99887766, 'payments' => [['id' => 1122334465, 'status' => 'approved']]]);
        $this->mpclient->push_payment([
            'id' => 1122334465,
            'status' => 'pending',
            'external_reference' => $txn->externalreference,
        ]);
        $this->assertSame(200, $this->notify('99887766', $instance, 'merchant_order')['status']);
        $this->assertFalse(is_enrolled(\context_course::instance($course->id), $buyer, '', true));
    }

    /** The same payment can change status twice within the webhook cache lifetime. */
    public function test_checkout_approval_and_fast_refund(): void {
        $this->check_refund_sequence(false);
    }

    /** Checkout Pro also returned live_mode=true for the verified test seller. */
    public function test_checkout_refund_with_live_flag(): void {
        $this->check_refund_sequence(true);
    }

    /** Exercise signed status changes mixed with rejected legacy deliveries. */
    private function check_refund_sequence(bool $livemode): void {
        global $DB;
        $this->setup_plugin();
        $component = 'enrol_mercadopagocpro';
        foreach (['environment' => 'test', 'testaccesstoken' => 'TEST-MOCK', 'testpublickey' => 'TEST-MOCK-KEY',
                'testwebhooksecret' => 'TEST-WEBHOOK-SECRET', 'requiresignature' => 1,
                'reversalaction' => instance_settings::REVERSAL_SUSPEND] as $key => $value) {
            set_config($key, $value, $component);
        }
        [$course, $instance] = $this->create_course_with_instance(['currency' => 'BRL', 'enrolperiod' => 30 * DAYSECS]);
        $buyer = $this->getDataGenerator()->create_user();
        $this->setUser($buyer);
        $this->mpclient->push_preference('PREF-BRL');
        set_config('salesenabled', 1, 'enrol_mercadopagocpro');
        $order = (new local\checkout_service())->start($instance, $buyer);
        // Payment and refund webhooks must still settle after sales are paused.
        set_config('salesenabled', 0, 'enrol_mercadopagocpro');
        $txn = $order['transaction'];
        $this->assertSame('PREF-BRL', $txn->preferenceid);
        $this->assertSame($txn->externalreference, $this->mpclient->last_payload()['external_reference']);
        parse_str(parse_url($this->mpclient->last_payload()['notification_url'], PHP_URL_QUERY), $params);
        $this->assertSame((string)$instance->id, $params['enrolid']);
        $this->assertSame('webhooks', $params['source_news']);
        $this->setUser(null);
        $context = \context_course::instance($course->id);
        $this->assertFalse(is_enrolled($context, $buyer, '', true));
        foreach (['pending', 'approved', 'refunded'] as $index => $state) {
            $this->mpclient->push_payment(['id' => 123456789, 'currency_id' => 'BRL', 'live_mode' => $livemode,
                'external_reference' => $txn->externalreference, 'status' => $state]);
            $event = ['id' => 901 + $index, 'action' => $index ? 'payment.updated' : 'payment.created'];
            $this->assertSame(200, $this->notify('123456789', $instance, 'payment', $event)['status']);
            $this->assertSame($state, transaction::get($txn->id)->status);
            $this->assertSame($state === 'approved', is_enrolled($context, $buyer, '', true));
            if ($state === 'approved') {
                $ue = $DB->get_record('user_enrolments', ['userid' => $buyer->id, 'enrolid' => $instance->id], '*', MUST_EXIST);
                $this->assertEquals(30 * DAYSECS, $ue->timeend - $ue->timestart);
                $this->notify('123456789', $instance, 'payment', $event);
                $this->assertCount(3, $this->mpclient->requests, 'A repeated event should not query the payment twice');
                // Legacy IPNs can arrive alongside the signed webhook for the same checkout.
                foreach (['payment', 'merchant_order'] as $topic) {
                    $response = (new webhook_handler())->handle(
                        ['enrolid' => $instance->id, 'topic' => $topic, 'id' => '123456789'],
                        ['x-signature' => 'invalid'],
                        json_encode(['topic' => $topic, 'resource' => '123456789']),
                        '10.0.0.71'
                    );
                    $this->assertSame(401, $response['status']);
                    $this->assertCount(3, $this->mpclient->requests);
                    $this->assertTrue(is_enrolled($context, $buyer, '', true));
                }
            } else if ($state === 'refunded') {
                $this->assertSame(200, $this->notify('123456789', $instance, 'payment', $event)['status']);
                $this->assertCount(4, $this->mpclient->requests);
                $this->assertEquals(ENROL_USER_SUSPENDED, $DB->get_field('user_enrolments', 'status',
                    ['userid' => $buyer->id, 'enrolid' => $instance->id], MUST_EXIST));
                $this->assertFalse(is_enrolled($context, $buyer, '', true));
            }
        }
        $this->assertSame(status::ENROLMENT_SUSPENDED, transaction::get($txn->id)->enrolmentstate);
        foreach (['payment_approved', 'payment_reversed'] as $type) {
            $messages = $this->messagesink->get_messages_by_component_and_type($component, $type);
            $this->assertCount(1, $messages);
            $this->assertEquals($buyer->id, reset($messages)->useridto);
            if ($type === 'payment_approved') {
                $this->assertStringContainsString(userdate($ue->timeend, '', $buyer->timezone), reset($messages)->fullmessage);
            }
        }
    }
}
