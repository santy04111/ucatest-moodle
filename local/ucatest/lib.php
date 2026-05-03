<?php
defined('MOODLE_INTERNAL') || die();

function local_ucatest_get_real_quizzes_for_user(int $userid): array {
    global $DB, $CFG;

    require_once($CFG->dirroot . '/course/lib.php');
    require_once($CFG->dirroot . '/lib/enrollib.php');

    $results = [];

    $courses = enrol_get_my_courses(['id', 'fullname', 'shortname'], 'fullname ASC');

    foreach ($courses as $course) {
        $modinfo = get_fast_modinfo($course);

        foreach ($modinfo->get_cms() as $cm) {
            if ($cm->modname !== 'quiz' || !$cm->uservisible) {
                continue;
            }

            $quiz = $DB->get_record('quiz', ['id' => $cm->instance], '*', MUST_EXIST);

            $sectionname = 'Sin tema';
            $sections = $modinfo->get_section_info_all();

            if (isset($sections[$cm->sectionnum])) {
                $section = $sections[$cm->sectionnum];
                if (!empty($section->name)) {
                    $sectionname = format_string($section->name);
                } else if ($cm->sectionnum > 0) {
                    $sectionname = 'Tema ' . $cm->sectionnum;
                }
            }

            $questioncount = $DB->count_records('quiz_slots', ['quizid' => $quiz->id]);

            $timelabel = !empty($quiz->timelimit)
                ? round($quiz->timelimit / 60) . ' min'
                : 'Sin límite';

            $results[] = [
                'id' => $quiz->id,
                'cmid' => $cm->id,
                'title' => format_string($cm->name),
                'courseid' => $course->id,
                'course' => format_string($course->fullname),
                'topic' => $sectionname,
                'questions' => $questioncount,
                'timelabel' => $timelabel,
                'url' => $cm->url ? $cm->url->out(false) : '',
            ];
        }
    }

    return $results;
}