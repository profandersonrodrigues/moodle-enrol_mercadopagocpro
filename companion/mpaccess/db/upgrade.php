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

function xmldb_block_mpaccess_upgrade($oldversion) {
    global $DB;
    if ($oldversion < 2026122401) {
        $manager = $DB->get_manager();
        if (!$manager->table_exists('block_mpaccess_history')) {
            $manager->install_from_xmldb_file(__DIR__ . '/install.xml');
        }
        upgrade_block_savepoint(true, 2026122401, 'mpaccess');
    }
    if ($oldversion < 2026122402) {
        $manager = $DB->get_manager();
        $table = new xmldb_table('block_mpaccess_history');
        $field = new xmldb_field('refundqueued', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');
        if (!$manager->field_exists($table, $field)) {
            $manager->add_field($table, $field);
        }
        upgrade_block_savepoint(true, 2026122402, 'mpaccess');
    }
    return true;
}
