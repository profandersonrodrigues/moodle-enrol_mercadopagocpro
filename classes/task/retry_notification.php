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

namespace enrol_mercadopagocpro\task;

use enrol_mercadopagocpro\local\{instance_settings, payment_notifier, status, transaction};

/** Retry a failed handoff only while its original payment state is relevant. */
final class retry_notification extends \core\task\adhoc_task {
    public function execute(): void {
        global $DB;
        $data = $this->get_custom_data();
        $txn = transaction::get($data->txn);
        if (!$txn || (string)$txn->paymentid !== $data->payment) {
            return;
        }
        $instance = $DB->get_record('enrol', ['id' => $txn->enrolid, 'enrol' => 'mercadopagocpro']);
        if (!$instance || !instance_settings::from_instance($instance)->notifications) {
            return;
        }
        $current = match ($data->event) {
            payment_notifier::EVENT_APPROVED => $txn->status === status::APPROVED
                && $txn->enrolmentstate === status::ENROLMENT_ACTIVE,
            payment_notifier::EVENT_REVIEW => $txn->status === status::APPROVED
                && $txn->enrolmentstate !== status::ENROLMENT_ACTIVE,
            payment_notifier::EVENT_PENDING => in_array($txn->status, [status::PENDING, status::IN_PROCESS, status::AUTHORIZED], true),
            payment_notifier::EVENT_FAILED => in_array($txn->status, [status::REJECTED, status::CANCELLED], true),
            payment_notifier::EVENT_REVERSED => in_array($txn->status, status::reversing(), true),
            default => false,
        };
        if ($current) {
            (new payment_notifier($data->recipient))->send($data->event, $instance, $txn);
        }
    }
}
