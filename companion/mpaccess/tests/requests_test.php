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
use enrol_mercadopagocpro\local\instance_settings;
use core_privacy\local\request\approved_contextlist;

defined('MOODLE_INTERNAL') || die();
global $CFG;
require_once($CFG->dirroot . '/enrol/mercadopagocpro/tests/helper_trait.php');

#[\PHPUnit\Framework\Attributes\CoversClass(requests::class)]
final class requests_test extends \advanced_testcase {
    use \enrol_mercadopagocpro\helper_trait;

    private function purchase(): array {
        global $DB;
        $this->setup_plugin();
        [$course, $instance] = $this->create_course_with_instance();
        $buyer = $this->getDataGenerator()->create_user();
        enrol_get_plugin('mercadopagocpro')->enrol_user($instance, $buyer->id, $instance->roleid);
        $this->setUser($buyer);
        $txn = transaction::create($instance, $buyer, instance_settings::from_instance($instance));
        $DB->update_record(transaction::TABLE, ['id' => $txn->id, 'status' => 'approved', 'paymentid' => '12345']);
        return [(int)$course->id, (int)$txn->id, $buyer, $instance];
    }

    public function test_protocol_and_history_survive_suspension(): void {
        global $DB;
        [$cid, $tid, $buyer, $instance] = $this->purchase();
        $id = requests::submit($cid, $tid, 0, 'opened', 'Please review', false);
        $this->assertSame($id, requests::submit($cid, $tid, 0, 'opened', 'Duplicate', false));
        $this->assertCount(1, requests::history($cid, $tid, false));
        $this->setAdminUser();
        foreach (['review', 'forwarded', 'closed'] as $rev => $stage) {
            $this->assertSame($id, requests::submit($cid, $tid, $rev + 1, $stage, 'Reply', true));
        }
        $this->assertSame('approved', transaction::get($tid)->status);
        $ctx = \context_course::instance($cid);
        $this->assertTrue(is_enrolled($ctx, $buyer, '', true));
        $DB->set_field('user_enrolments', 'status', ENROL_USER_SUSPENDED,
            ['userid' => $buyer->id, 'enrolid' => $instance->id]);
        $this->setUser($buyer);
        $this->assertFalse(is_enrolled($ctx, $buyer, '', true));
        $this->assertSame(['opened', 'review', 'forwarded', 'closed'],
            array_column(requests::history($cid, $tid, false), 'stage'));
        $this->assertContains((int)$ctx->id, array_map('intval', privacy\provider::get_contexts_for_userid($buyer->id)->get_contextids()));
        privacy\provider::delete_data_for_user(new approved_contextlist($buyer, 'block_mpaccess', [$ctx->id]));
        $this->assertSame([], requests::history($cid, $tid, false));
    }

    public function test_another_student_cannot_read_or_submit(): void {
        [$cid, $tid] = $this->purchase();
        requests::submit($cid, $tid, 0, 'opened', 'Private', false);
        $this->setUser($this->getDataGenerator()->create_user());
        $this->assertSame([], requests::history($cid, $tid, false));
        $this->expectException(\moodle_exception::class);
        requests::submit($cid, $tid, 0, 'opened', 'Other', false);
    }

    public function test_student_cannot_act_as_staff(): void {
        [$cid, $tid] = $this->purchase();
        requests::submit($cid, $tid, 0, 'opened', 'Private', false);
        $this->expectException(\required_capability_exception::class);
        requests::submit($cid, $tid, 1, 'review', 'Invalid', true);
    }

    public function test_pending_payment_rejected(): void {
        global $DB;
        [$cid, $tid] = $this->purchase();
        $DB->set_field(transaction::TABLE, 'status', 'pending', ['id' => $tid]);
        $this->expectException(\moodle_exception::class);
        requests::submit($cid, $tid, 0, 'opened', 'Review', false);
    }

    public function test_stale_revision_rejected(): void {
        [$cid, $tid] = $this->purchase();
        requests::submit($cid, $tid, 0, 'opened', 'Review', false);
        $this->setAdminUser();
        requests::submit($cid, $tid, 1, 'review', 'Response', true);
        $this->expectException(\moodle_exception::class);
        requests::submit($cid, $tid, 1, 'declined', 'Outdated', true);
    }

    /** Each stage has its own private student and staff notification. */
    public function test_case_mail_and_confirmed_refund(): void {
        global $DB;
        [$cid, $tid, $buyer] = $this->purchase();
        $manager = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($manager->id, $cid, 'manager');
        $id = requests::submit($cid, $tid, 0, 'opened', 'PRIVATE-NOTE', false);
        requests::submit($cid, $tid, 0, 'opened', 'Duplicate', false);
        $this->setUser($manager);
        foreach (['review', 'forwarded', 'review', 'forwarded', 'closed'] as $rev => $stage) {
            requests::submit($cid, $tid, $rev + 1, $stage, 'PRIVATE-REPLY', true);
        }
        $job = new task\confirm_refunds();
        $job->execute();
        $this->assertEquals(0, $DB->get_field(requests::TABLE, 'refundqueued', ['id' => $id]));
        $DB->set_field(transaction::TABLE, 'status', 'charged_back', ['id' => $tid]);
        $job->execute();
        $this->assertEquals(0, $DB->get_field(requests::TABLE, 'refundqueued', ['id' => $id]));
        $DB->set_field(transaction::TABLE, 'status', 'refunded', ['id' => $tid]);
        $job->execute();
        $job->execute();
        $this->assertEquals(1, $DB->get_field(requests::TABLE, 'refundqueued', ['id' => $id]));
        foreach (\core\task\manager::get_adhoc_tasks(task\case_notice::class) as $notice) {
            $notice->execute();
        }
        foreach (['case_student' => $buyer, 'case_team' => $manager] as $provider => $recipient) {
            $messages = $this->messagesink->get_messages_by_component_and_type('block_mpaccess', $provider);
            $messages = array_filter($messages, static fn($m) => $m->useridto == $recipient->id);
            $this->assertCount(7, $messages);
            $this->assertCount(1, array_filter($messages, static fn($m) => str_contains($m->subject, 'Refund confirmed')));
            foreach ($messages as $message) {
                $this->assertStringContainsString(requests::protocol($id), $message->subject);
                $this->assertStringNotContainsString('PRIVATE-', $message->fullmessage);
                $this->assertStringContainsString('staff=' . (int)($provider === 'case_team'), $message->fullmessage);
            }
        }
    }

    public function test_decline_and_staff_permission_removed_before_delivery(): void {
        [$cid, $tid, $buyer] = $this->purchase();
        $manager = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($manager->id, $cid, 'manager');
        requests::submit($cid, $tid, 0, 'opened', 'Private', false);
        $this->setUser($manager);
        requests::submit($cid, $tid, 1, 'review', 'Review', true);
        requests::submit($cid, $tid, 2, 'declined', 'Declined', true);
        $this->setAdminUser();
        role_unassign_all(['userid' => $manager->id, 'contextid' => \context_course::instance($cid)->id]);
        foreach (\core\task\manager::get_adhoc_tasks(task\case_notice::class) as $notice) {
            $notice->execute();
        }
        $team = $this->messagesink->get_messages_by_component_and_type('block_mpaccess', 'case_team');
        $this->assertEmpty(array_filter($team, static fn($m) => $m->useridto == $manager->id));
        $mail = $this->messagesink->get_messages_by_component_and_type('block_mpaccess', 'case_student');
        $this->assertCount(3, $mail);
        $this->assertCount(1, array_filter($mail, static fn($m) => str_contains($m->subject, 'Declined')));
    }
}
