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

namespace block_mpaccess\privacy;

use block_mpaccess\requests;
use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/** Support messages belong to the requesting student in the course context. */
final class provider implements \core_privacy\local\metadata\provider,
        \core_privacy\local\request\core_userlist_provider, \core_privacy\local\request\plugin\provider {
    public static function get_metadata(collection $items): collection {
        $items->add_database_table(requests::TABLE, [
            'userid' => 'privacy:owner', 'txnid' => 'privacy:payment', 'stage' => 'privacy:stage',
            'note' => 'privacy:note', 'timecreated' => 'privacy:date',
        ], 'privacy:history');
        return $items;
    }

    public static function get_contexts_for_userid(int $userid): contextlist {
        $list = new contextlist();
        $list->add_from_sql('SELECT DISTINCT c.id FROM {context} c JOIN {' . requests::TABLE . '}
            h ON h.courseid = c.instanceid WHERE c.contextlevel = :level AND h.userid = :buyer',
            ['level' => CONTEXT_COURSE, 'buyer' => $userid]);
        return $list;
    }

    public static function get_users_in_context(userlist $userlist) {
        $ctx = $userlist->get_context();
        if ($ctx instanceof \context_course) {
            $userlist->add_from_sql('userid', 'SELECT DISTINCT userid FROM {' . requests::TABLE .
                '} WHERE courseid = :course', ['course' => $ctx->instanceid]);
        }
    }

    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;
        foreach ($contextlist->get_contexts() as $ctx) {
            if ($ctx instanceof \context_course) {
                $rows = $DB->get_records(requests::TABLE, ['courseid' => $ctx->instanceid,
                    'userid' => $contextlist->get_user()->id], 'id');
                if ($rows) {
                    writer::with_context($ctx)->export_data([get_string('privacy:history', 'block_mpaccess')],
                        (object)['history' => array_values($rows)]);
                }
            }
        }
    }

    public static function delete_data_for_all_users_in_context(\context $context) {
        global $DB;
        if ($context instanceof \context_course) {
            $DB->delete_records(requests::TABLE, ['courseid' => $context->instanceid]);
        }
    }

    public static function delete_data_for_user(approved_contextlist $contextlist) {
        global $DB;
        foreach ($contextlist->get_contexts() as $ctx) {
            if ($ctx instanceof \context_course) {
                $DB->delete_records(requests::TABLE, ['courseid' => $ctx->instanceid,
                    'userid' => $contextlist->get_user()->id]);
            }
        }
    }

    public static function delete_data_for_users(approved_userlist $userlist) {
        global $DB;
        $ctx = $userlist->get_context();
        if ($ctx instanceof \context_course && $userlist->get_userids()) {
            [$sql, $params] = $DB->get_in_or_equal($userlist->get_userids());
            $DB->delete_records_select(requests::TABLE, "courseid = ? AND userid $sql",
                array_merge([$ctx->instanceid], $params));
        }
    }
}
