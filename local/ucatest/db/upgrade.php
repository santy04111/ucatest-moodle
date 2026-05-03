<?php
defined('MOODLE_INTERNAL') || die();

function xmldb_local_ucatest_upgrade($oldversion) {
    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2026041602) {

        // Tabla: local_ucatest_progress.
        $table = new xmldb_table('local_ucatest_progress');

        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('totalpoints', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('currentlevel', XMLDB_TYPE_CHAR, '50', null, XMLDB_NOTNULL, null, 'Inicial');
            $table->add_field('quizzescompleted', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('lastquizid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('userid_unique', XMLDB_KEY_UNIQUE, ['userid']);

            $dbman->create_table($table);
        }

        // Tabla: local_ucatest_pointslog.
        $table = new xmldb_table('local_ucatest_pointslog');

        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('quizid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('attemptid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('actiontype', XMLDB_TYPE_CHAR, '50', null, XMLDB_NOTNULL, null, 'quiz_completed');
            $table->add_field('scorepercent', XMLDB_TYPE_NUMBER, '10, 2', null, XMLDB_NOTNULL, null, '0.00');
            $table->add_field('pointsawarded', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('description', XMLDB_TYPE_TEXT, null, null, null, null, null);
            $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

            $table->add_index('userid_idx', XMLDB_INDEX_NOTUNIQUE, ['userid']);
            $table->add_index('quizid_idx', XMLDB_INDEX_NOTUNIQUE, ['quizid']);
            $table->add_index('attemptid_action_idx', XMLDB_INDEX_UNIQUE, ['attemptid', 'actiontype']);

            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(true, 2026041602, 'local', 'ucatest');
    }

    if ($oldversion < 2026041603) {

        // Tabla: local_ucatest_badges.
        $table = new xmldb_table('local_ucatest_badges');

        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('badgecode', XMLDB_TYPE_CHAR, '50', null, XMLDB_NOTNULL, null, null);
            $table->add_field('badgename', XMLDB_TYPE_CHAR, '100', null, XMLDB_NOTNULL, null, null);
            $table->add_field('description', XMLDB_TYPE_TEXT, null, null, null, null, null);
            $table->add_field('timeawarded', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_index('userid_idx', XMLDB_INDEX_NOTUNIQUE, ['userid']);
            $table->add_index('badgecode_idx', XMLDB_INDEX_NOTUNIQUE, ['badgecode']);
            $table->add_index('userid_badgecode_unique', XMLDB_INDEX_UNIQUE, ['userid', 'badgecode']);

            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(true, 2026041603, 'local', 'ucatest');
    }

    return true;
}