<?php
defined('MOODLE_INTERNAL') || die();

$plugin->component = 'local_ucatest';
$plugin->version   = 2026041603;
$plugin->requires  = 2022041900;
$plugin->dependencies = [
    'mod_quiz' => ANY_VERSION,
];