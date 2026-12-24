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

defined('MOODLE_INTERNAL') || die();

/** Display the current learner's paid access on the course page. */
class block_mpaccess extends block_base {
    public function init() {
        $this->title = get_string('pluginname', 'block_mpaccess');
    }

    public function has_config() {
        return true;
    }

    public function applicable_formats() {
        return ['course-view' => true, 'all' => false];
    }

    public function get_content() {
        global $DB, $USER;
        $this->content = (object)['text' => '', 'footer' => ''];
        $courseid = $this->page->course->id;
        if ($courseid == SITEID || !isloggedin() || isguestuser() || !enrol_is_enabled('mercadopagocpro')) {
            return $this->content;
        }
        $url = new moodle_url('/blocks/mpaccess/refunds.php', ['courseid' => $courseid]);
        if (has_capability(\block_mpaccess\requests::CAP, context_course::instance($courseid))) {
            $queue = new moodle_url($url, ['staff' => 1]);
            $this->content->text = html_writer::link($queue, get_string('queue', 'block_mpaccess'));
        }
        $now = time();
        $sql = "SELECT ue.id, ue.timestart, ue.timecreated, ue.timeend, e.expirythreshold, e.expirynotify
                  FROM {user_enrolments} ue
                  JOIN {enrol} e ON e.id = ue.enrolid
                 WHERE ue.userid = ? AND e.courseid = ? AND e.enrol = ?
                   AND e.status = ? AND ue.status = ? AND ue.timestart <= ?
                   AND (ue.timeend = 0 OR ue.timeend > ?)
              ORDER BY CASE WHEN ue.timeend = 0 THEN 0 ELSE 1 END, ue.timeend DESC, ue.id DESC";
        $rows = $DB->get_records_sql($sql, [$USER->id, $courseid, 'mercadopagocpro',
            ENROL_INSTANCE_ENABLED, ENROL_USER_ACTIVE, $now, $now], 0, 1);
        if (!$row = reset($rows)) {
            return $this->content;
        }
        $start = userdate($row->timestart ?: $row->timecreated);
        $end = $row->timeend ? userdate($row->timeend) : get_string('unlimited', 'block_mpaccess');
        $this->content->text .= html_writer::tag('dl',
            html_writer::tag('dt', get_string('start', 'block_mpaccess')) . html_writer::tag('dd', s($start)) .
            html_writer::tag('dt', get_string('end', 'block_mpaccess')) . html_writer::tag('dd', s($end)));
        $window = $row->expirynotify && $row->expirythreshold ? $row->expirythreshold : 7 * DAYSECS;
        $remaining = $row->timeend - $now;
        if ($remaining > 0 && $remaining <= $window) {
            $days = (int)ceil($remaining / DAYSECS);
            $label = get_string($days === 1 ? 'lastday' : 'daysleft', 'block_mpaccess', $days);
            $this->content->text .= html_writer::div($label, 'alert alert-warning mb-0');
        }
        $this->content->text .= html_writer::div(html_writer::link($url, get_string('myrequests', 'block_mpaccess'),
            ['class' => 'btn btn-outline-primary']), 'mt-3');
        // Compose locally. Never include account data, payment IDs or a cancellation action.
        $email = trim((string)get_config('block_mpaccess', 'refundemail'));
        if ($email !== '' && validate_email($email) && !preg_match('/[\s?#%,;<>]/', $email)) {
            $subject = get_string('refundsubject', 'block_mpaccess');
            $body = get_string('refundbody', 'block_mpaccess', (int)$courseid);
            $href = 'mailto:' . $email . '?subject=' . rawurlencode($subject) . '&body=' . rawurlencode($body);
            $this->content->text .= html_writer::div(
                html_writer::tag('a', get_string('refundlink', 'block_mpaccess'), ['href' => $href]) .
                html_writer::div(s($email), 'small text-break') .
                html_writer::div(get_string('refundnotice', 'block_mpaccess'), 'small mt-1'),
                'mt-3'
            );
        }
        return $this->content;
    }
}
