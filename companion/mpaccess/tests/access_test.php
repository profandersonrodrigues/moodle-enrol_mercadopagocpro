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

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/enrol/mercadopagocpro/tests/helper_trait.php');

/** Course access is private and follows the actual enrolment. */
#[\PHPUnit\Framework\Attributes\CoversClass(\block_mpaccess::class)]
final class access_test extends \advanced_testcase {
    use \enrol_mercadopagocpro\helper_trait;

    public function test_access_window_and_visibility(): void {
        global $DB, $PAGE;
        $this->setup_plugin();
        [$course, $instance] = $this->create_course_with_instance(['expirynotify' => 2, 'expirythreshold' => 5 * DAYSECS]);
        $student = $this->getDataGenerator()->create_user();
        $plugin = enrol_get_plugin('mercadopagocpro');
        $now = time();
        $plugin->enrol_user($instance, $student->id, $instance->roleid, $now - DAYSECS, $now + 6 * DAYSECS);
        $this->setUser($student);
        $PAGE->set_course($course);
        $block = block_instance('mpaccess');
        $block->page = $PAGE;
        $params = ['userid' => $student->id, 'enrolid' => $instance->id];
        $this->assertStringContainsString(userdate($now + 6 * DAYSECS), $block->get_content()->text);
        $this->assertStringNotContainsString('alert-warning', $block->get_content()->text);
        $this->assertStringNotContainsString('mailto:', $block->get_content()->text);
        set_config('refundemail', 'help@example.org?bcc=other@example.org', 'block_mpaccess');
        $this->assertStringNotContainsString('mailto:', $block->get_content()->text);
        set_config('refundemail', 'help@example.org', 'block_mpaccess');
        $html = $block->get_content()->text;
        $this->assertStringContainsString('mailto:help@example.org?subject=', $html);
        $this->assertStringContainsString('course number ' . $course->id, rawurldecode($html));
        $this->assertStringNotContainsString($student->email, $html);
        $this->assertTrue(is_enrolled(\context_course::instance($course->id), $student, '', true));
        $DB->set_field('user_enrolments', 'timeend', $now + 4 * DAYSECS, $params);
        $this->assertStringContainsString('4 days', $block->get_content()->text);
        $DB->set_field('user_enrolments', 'timeend', $now + HOURSECS, $params);
        $this->assertStringContainsString('24 hours', $block->get_content()->text);
        $DB->set_field('user_enrolments', 'timeend', $now - 1, $params);
        $this->assertSame('', $block->get_content()->text);
        $DB->set_field('user_enrolments', 'timeend', 0, $params);
        $this->assertStringContainsString('No expiry date', $block->get_content()->text);
        $this->setUser($this->getDataGenerator()->create_user());
        $this->assertSame('', $block->get_content()->text);
        $this->setUser($student);
        $DB->set_field('user_enrolments', 'status', ENROL_USER_SUSPENDED, $params);
        $this->assertSame('', $block->get_content()->text);
    }
}
