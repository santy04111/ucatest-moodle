<?php
defined('MOODLE_INTERNAL') || die();

function theme_ucatest_get_main_scss_content($theme) {
    global $CFG;

    $scss = '';
    $filename = $CFG->dirroot . '/theme/boost/scss/preset/default.scss';

    if (file_exists($filename)) {
        $scss = file_get_contents($filename);
    }

    return $scss;
}

function theme_ucatest_get_pre_scss($theme) {
    return '';
}

function theme_ucatest_get_extra_scss($theme) {
    global $CFG;

    $scss = '';
    $filename = $CFG->dirroot . '/theme/ucatest/scss/post.scss';

    if (file_exists($filename)) {
        $scss = file_get_contents($filename);
    }

    return $scss;
}

function local_ucatest_extend_navigation(global_navigation $navigation) {
    global $USER;

    if (!isloggedin() || isguestuser()) {
        return;
    }

    $url = new moodle_url('/local/ucatest/progreso.php');
    $node = navigation_node::create(
        'Mi progreso',
        $url,
        navigation_node::TYPE_CUSTOM,
        'Mi progreso',
        'local_ucatest_miprogreso',
        new pix_icon('i/report', '')
    );

    $navigation->add_node($node);
}