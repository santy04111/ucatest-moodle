<?php
require_once(__DIR__ . '/../../config.php');

require_login();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/ucatest/index.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title('UCATEST');
$PAGE->set_heading('UCATEST');

echo $OUTPUT->header();

echo html_writer::tag('h2', 'UCATEST funcionando');
echo html_writer::link(
    new moodle_url('/local/ucatest/explorar_quizzes.php'),
    'Ir a Explorar quizzes',
    ['class' => 'btn btn-primary']
);

echo $OUTPUT->footer();