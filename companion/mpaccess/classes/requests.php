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

namespace block_mpaccess;

use enrol_mercadopagocpro\local\transaction;

/** A support decision never mutates an enrolment or a payment. */
final class requests {
    public const TABLE = 'block_mpaccess_history';
    public const CAP = 'block/mpaccess:managerefunds';

    public static function protocol(int $id): string {
        return sprintf('MP-%08d', $id);
    }

    /** Restrict all reads to the current buyer or the explicitly selected staff queue. */
    public static function history(int $courseid, int $txnid, bool $staff): array {
        global $USER, $DB;
        $where = ['courseid' => $courseid, 'txnid' => $txnid];
        if ($staff) {
            require_capability(self::CAP, \context_course::instance($courseid));
        } else {
            $where['userid'] = $USER->id;
        }
        return $DB->get_records(self::TABLE, $where, 'revision ASC');
    }

    public static function choices(string $stage): array {
        return match ($stage) {
            'opened' => ['review'],
            'review' => ['declined', 'forwarded'],
            'forwarded' => ['review', 'closed'],
            default => [],
        };
    }

    /** Return the initial entry id, which remains the protocol throughout the request. */
    public static function submit(int $courseid, int $txnid, int $revision, string $stage, string $note, bool $staff): int {
        global $DB, $USER;
        $note = trim(clean_param($note, PARAM_TEXT));
        if (!isloggedin() || isguestuser() || $note === '' || \core_text::strlen($note) > 1000) {
            throw new \moodle_exception('badnote', 'block_mpaccess');
        }
        $lock = \core\lock\lock_config::get_lock_factory('block_mpaccess')->get_lock('refund-' . $txnid, 5);
        if (!$lock) {
            throw new \moodle_exception('refreshrequest', 'block_mpaccess');
        }
        try {
            $entries = self::history($courseid, $txnid, $staff);
            $first = reset($entries);
            $last = end($entries);
            if ($staff) {
                if (!$last || $last->revision != $revision || $first->userid == $USER->id ||
                        !in_array($stage, self::choices($last->stage), true)) {
                    throw new \moodle_exception('refreshrequest', 'block_mpaccess');
                }
                $userid = $first->userid;
            } else {
                $userid = $USER->id;
                if ($revision !== 0 || $stage !== 'opened') {
                    throw new \moodle_exception('refreshrequest', 'block_mpaccess');
                }
                if ($first) {
                    return (int)$first->id;
                }
                $txn = $DB->get_record(transaction::TABLE, ['id' => $txnid, 'courseid' => $courseid,
                    'userid' => $userid, 'status' => 'approved']);
                if (!$txn || empty($txn->paymentid)) {
                    throw new \moodle_exception('noteligible', 'block_mpaccess');
                }
            }
            $tx = $DB->start_delegated_transaction();
            $id = $DB->insert_record(self::TABLE, [
                'courseid' => $courseid, 'txnid' => $txnid, 'userid' => $userid,
                'revision' => $revision + 1, 'stage' => $stage, 'note' => $note, 'timecreated' => time(),
            ]);
            task\case_notice::enqueue($id, $courseid, $userid);
            $tx->allow_commit();
            return (int)($first->id ?? $id);
        } finally {
            $lock->release();
        }
    }
}
