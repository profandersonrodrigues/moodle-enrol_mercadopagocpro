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

/** A closed support case is never evidence of a financial refund. */
final class confirm_refunds extends \core\task\scheduled_task {
    public function get_name(): string {
        return get_string('confirmrefunds', 'block_mpaccess');
    }

    public function execute(): void {
        global $DB;
        $sql = 'SELECT h.id FROM {' . requests::TABLE . '} h JOIN {' . transaction::TABLE . '} t
                    ON t.id = h.txnid AND t.userid = h.userid AND t.courseid = h.courseid
                 WHERE h.revision = 1 AND h.refundqueued = 0 AND t.status = :status
                   AND t.paymentid IS NOT NULL ORDER BY h.id';
        foreach ($DB->get_records_sql($sql, ['status' => status::REFUNDED], 0, 200) as $row) {
            $lock = \core\lock\lock_config::get_lock_factory('block_mpaccess')->get_lock('confirm-' . $row->id, 0);
            if (!$lock) {
                continue;
            }
            try {
                $case = $DB->get_record(requests::TABLE, ['id' => $row->id, 'refundqueued' => 0]);
                if (!$case || !case_notice::is_refunded($case)) {
                    continue;
                }
                $tx = $DB->start_delegated_transaction();
                case_notice::enqueue($case->id, $case->courseid, $case->userid, true);
                $DB->set_field(requests::TABLE, 'refundqueued', 1, ['id' => $case->id]);
                $tx->allow_commit();
            } finally {
                $lock->release();
            }
        }
    }
}
