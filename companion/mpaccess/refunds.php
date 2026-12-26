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
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

use block_mpaccess\requests;
use enrol_mercadopagocpro\local\transaction;
use enrol_mercadopagocpro\local\status;

require_once(__DIR__ . '/../../config.php');

require_login(null, false);
if (isguestuser()) {
    throw new moodle_exception('requireloginerror');
}
$courseid = required_param('courseid', PARAM_INT);
$staff = optional_param('staff', false, PARAM_BOOL);
$txnid = optional_param('txn', 0, PARAM_INT);
$page = max(0, optional_param('page', 0, PARAM_INT));
$context = context_course::instance($courseid);
if ($staff) {
    require_capability(requests::CAP, $context);
}
$component = 'block_mpaccess';
$str = static fn($key) => get_string($key, 'block_mpaccess');
$url = new moodle_url('/blocks/mpaccess/refunds.php', ['courseid' => $courseid, 'staff' => (int)$staff]);
$detail = new moodle_url($url, ['txn' => $txnid]);
$PAGE->set_context(context_system::instance());
$PAGE->set_url($txnid ? $detail : $url);
$PAGE->set_pagelayout('standard');
$PAGE->set_cacheable(false);
$title = $str($staff ? 'queue' : 'myrequests');
$PAGE->set_title($title);
$PAGE->set_heading($title);

if (data_submitted()) {
    require_sesskey();
    requests::submit($courseid, $txnid, required_param('revision', PARAM_INT),
        required_param('stage', PARAM_ALPHA), required_param('note', PARAM_TEXT), $staff);
    redirect($detail, $str('saved'), null, \core\output\notification::NOTIFY_SUCCESS);
}

$where = 't.courseid = :cid';
$params = ['cid' => $courseid];
if ($staff) {
    $where .= ' AND h.id IS NOT NULL';
} else {
    $where .= " AND t.userid = :buyer AND (h.id IS NOT NULL OR
        (t.status = :approved AND t.paymentid IS NOT NULL AND t.paymentid <> ''))";
    $params['buyer'] = $USER->id;
    $params['approved'] = 'approved';
}
$from = ' FROM {' . transaction::TABLE . '} t LEFT JOIN {' . requests::TABLE . '} h
            ON h.txnid = t.id AND h.courseid = t.courseid AND h.userid = t.userid
           AND h.revision = (SELECT MAX(r.revision) FROM {' . requests::TABLE . '} r WHERE r.txnid = t.id)
         WHERE ' . $where;
$fields = 'SELECT t.id, t.userid, t.amount, t.currency, t.timecreated, t.status, h.stage, h.timecreated AS updated,
    (SELECT f.id FROM {' . requests::TABLE . '} f WHERE f.txnid = t.id AND f.revision = 1) AS protocol';
if ($txnid) {
    $txn = $DB->get_record_sql($fields . $from . ' AND t.id = :tid', $params + ['tid' => $txnid]);
    if (!$txn) {
        throw new moodle_exception('noteligible', $component);
    }
    $entries = requests::history($courseid, $txnid, $staff);
}
echo $OUTPUT->header();
echo html_writer::div($str('explain'), 'alert alert-info');
$payment = static function ($row) {
    return get_string('paymentlabel', 'block_mpaccess') . ' · ' . userdate($row->timecreated) . ' · ' . $row->currency . ' ' . format_float($row->amount, 2) .
        ' · ' . status::label($row->status) . ' · #' . $row->id;
};
if (!$txnid) {
    $count = $DB->count_records_sql('SELECT COUNT(1)' . $from, $params);
    $rows = $DB->get_records_sql($fields . $from . ' ORDER BY COALESCE(h.timecreated, t.timecreated) DESC, t.id DESC',
        $params, $page * 20, 20);
    if (!$rows) {
        echo $OUTPUT->notification($str('emptyqueue'), 'info');
    }
    foreach ($rows as $row) {
        $link = new moodle_url($url, ['txn' => $row->id]);
        $action = $str($row->stage ? 'viewcase' : 'startrequest');
        $summary = html_writer::div(s($payment($row)));
        if ($row->stage) {
            $summary .= html_writer::div(requests::protocol($row->protocol) . ' · ' . $str($row->stage), 'fw-bold');
        }
        $button = html_writer::link($link, $action, [
            'class' => 'btn btn-outline-primary mt-2',
            'aria-label' => $action . ' — ' . $str('paymentlabel') . ' #' . $row->id,
        ]);
        echo html_writer::div($summary . $button, 'border-bottom py-3');
    }
    echo $OUTPUT->paging_bar($count, $page, 20, $url);
} else {
    echo html_writer::link($url, $str('backtolist'));
    echo $OUTPUT->heading(s($payment($txn)), 2);
    if ($staff && has_capability('enrol/mercadopagocpro:viewtransactions', $context)) {
        $report = new moodle_url('/enrol/mercadopagocpro/transactions.php',
            ['courseid' => $courseid, 'userid' => $txn->userid]);
        echo html_writer::link($report, get_string('transactions', 'enrol_mercadopagocpro'));
    }
    $first = reset($entries);
    $last = end($entries);
    if ($first) {
        echo $OUTPUT->heading($str('protocol') . ' ' . requests::protocol($first->id), 2);
        echo html_writer::div($str('bookmark'), 'mb-3');
        foreach ($entries as $entry) {
            $actor = $str($entry->revision == 1 ? 'student' : 'team');
            echo html_writer::div(html_writer::tag('strong', $str($entry->stage)) .
                html_writer::div(s($actor . ' · ' . userdate($entry->timecreated)), 'small') .
                html_writer::div(nl2br(s($entry->note)), 'mt-2 text-break'), 'card card-body mb-2');
        }
    }
    $choices = $staff ? requests::choices($last->stage) : [];
    if ((!$staff && !$first) || ($staff && $choices && $txn->userid != $USER->id)) {
        echo html_writer::start_tag('form', ['method' => 'post', 'action' => $detail->out(false), 'class' => 'my-4']);
        foreach (['sesskey' => sesskey(), 'revision' => $last->revision ?? 0] as $key => $value) {
            echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $key, 'value' => $value]);
        }
        if ($staff) {
            echo html_writer::label($str('nextstage'), 'menustage');
            echo html_writer::select(array_combine($choices, array_map($str, $choices)), 'stage', '', ['' => get_string('choose')]);
        } else {
            echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'stage', 'value' => 'opened']);
        }
        echo html_writer::div(html_writer::label($str($staff ? 'reply' : 'reason'), 'requestnote'), 'mt-3');
        echo html_writer::tag('textarea', '', ['name' => 'note', 'id' => 'requestnote', 'rows' => 4,
            'class' => 'form-control', 'aria-describedby' => 'requesthelp', 'maxlength' => 1000, 'required' => 'required']);
        echo html_writer::div($str('safe'), 'form-text mb-3', ['id' => 'requesthelp']);
        echo html_writer::tag('button', $str($staff ? 'update' : 'startrequest'), ['type' => 'submit', 'class' => 'btn btn-primary']);
        echo html_writer::end_tag('form');
    }
}
echo $OUTPUT->footer();
