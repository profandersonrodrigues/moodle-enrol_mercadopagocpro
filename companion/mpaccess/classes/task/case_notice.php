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

namespace block_mpaccess\task;

use block_mpaccess\requests;
use enrol_mercadopagocpro\local\status;
use enrol_mercadopagocpro\local\transaction;

/** Queue separately so a failed recipient does not replay the whole team. */
final class case_notice extends \core\task\adhoc_task {
    public static function is_refunded(\stdClass $case): bool {
        $payment = transaction::get($case->txnid);
        return $payment && $payment->userid == $case->userid && $payment->courseid == $case->courseid
            && !empty($payment->paymentid) && $payment->status === status::REFUNDED;
    }

    public static function enqueue(int $entryid, int $courseid, int $buyer, bool $financial = false): void {
        $context = \context_course::instance($courseid);
        $team = get_users_by_capability($context, requests::CAP, 'u.id', 'u.id');
        $recipients = [$buyer => false];
        foreach ($team as $member) {
            if ($member->id != $buyer) {
                $recipients[$member->id] = true;
            }
        }
        foreach ($recipients as $recipient => $staff) {
            $task = new self();
            $task->set_component('block_mpaccess');
            $task->set_custom_data(compact('entryid', 'recipient', 'staff', 'financial'));
            \core\task\manager::queue_adhoc_task($task, true);
        }
    }

    public function execute(): void {
        global $DB;
        $data = $this->get_custom_data();
        $entry = $DB->get_record(requests::TABLE, ['id' => $data->entryid]);
        $user = \core_user::get_user($data->recipient);
        if (!$entry || !$user || $user->deleted || $user->suspended || !$user->confirmed || $user->auth === 'nologin') {
            return;
        }
        $ctx = \context_course::instance($entry->courseid, IGNORE_MISSING);
        if (!$ctx || ($data->financial && !self::is_refunded($entry))) {
            return;
        }
        if ($data->staff) {
            if ($user->id == $entry->userid || !has_capability(requests::CAP, $ctx, $user)) {
                return;
            }
        } else if ($user->id != $entry->userid) {
            return;
        }
        $first = $DB->get_field(requests::TABLE, 'id', ['txnid' => $entry->txnid, 'revision' => 1,
            'userid' => $entry->userid, 'courseid' => $entry->courseid]);
        if (!$first) {
            return;
        }
        $url = new \moodle_url('/blocks/mpaccess/refunds.php', ['courseid' => $entry->courseid,
            'txn' => $entry->txnid, 'staff' => (int)$data->staff]);
        $previous = force_current_language($user->lang);
        try {
            $component = 'block_mpaccess';
            $a = (object)[
                'protocol' => requests::protocol($first),
                'stage' => get_string($data->financial ? 'moneyreturned' : $entry->stage, $component),
                'revision' => $entry->revision,
                'url' => $url->out(false),
            ];
            $msg = new \core\message\message();
            $msg->component = $component;
            $msg->name = $data->staff ? 'case_team' : 'case_student';
            $msg->userfrom = \core_user::get_noreply_user();
            $msg->userto = $user;
            $msg->notification = 1;
            $msg->courseid = $entry->courseid;
            $msg->subject = get_string('casesubject', $component, $a);
            $msg->smallmessage = $msg->subject;
            $msg->fullmessage = get_string($data->financial ? 'moneybody' : 'casebody', $component, $a);
            $msg->fullmessageformat = FORMAT_PLAIN;
            $msg->fullmessagehtml = nl2br(s($msg->fullmessage)) . '<br>' .
                \html_writer::link($url, get_string('viewcase', $component));
            $msg->contexturl = $a->url;
            $msg->contexturlname = get_string('viewcase', $component);
            if (message_send($msg) === false) {
                throw new \moodle_exception('noticefailed', $component);
            }
        } finally {
            force_current_language($previous);
        }
    }
}
