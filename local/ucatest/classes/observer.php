<?php
namespace local_ucatest;

defined('MOODLE_INTERNAL') || die();

class observer {
    public static function quiz_attempt_submitted(\mod_quiz\event\attempt_submitted $event): void {
        \local_ucatest\local\gamification_service::process_quiz_attempt_submitted($event);
    }
}