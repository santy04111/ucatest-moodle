<?php
namespace local_ucatest\local;

defined('MOODLE_INTERNAL') || die();

class gamification_service {

    public static function process_quiz_attempt_submitted(\mod_quiz\event\attempt_submitted $event): void {
        global $DB;

        $attemptid = (int)$event->objectid;
        $userid = (int)$event->relateduserid;

        if (empty($userid)) {
            $userid = (int)$event->userid;
        }

        if (empty($attemptid) || empty($userid)) {
            return;
        }

        $alreadyprocessed = $DB->record_exists('local_ucatest_pointslog', [
            'attemptid' => $attemptid,
            'actiontype' => 'quiz_completed',
        ]);

        if ($alreadyprocessed) {
            return;
        }

        $attempt = $DB->get_record('quiz_attempts', ['id' => $attemptid], '*', MUST_EXIST);
        $quiz = $DB->get_record('quiz', ['id' => $attempt->quiz], '*', MUST_EXIST);

        $percentage = 0;
        if (!empty($quiz->grade) && $quiz->grade > 0 && $attempt->sumgrades !== null) {
            $percentage = round(($attempt->sumgrades / $quiz->grade) * 100, 2);
        }

        $points = 10;

        if ($percentage >= 90) {
            $points += 25;
        } else if ($percentage >= 70) {
            $points += 15;
        }

        $progress = $DB->get_record('local_ucatest_progress', ['userid' => $userid]);

        if (!$progress) {
            $progress = (object)[
                'userid' => $userid,
                'totalpoints' => 0,
                'currentlevel' => 'Inicial',
                'quizzescompleted' => 0,
                'lastquizid' => 0,
                'timemodified' => time(),
            ];
            $progress->id = $DB->insert_record('local_ucatest_progress', $progress);
        }

        $progress->totalpoints += $points;
        $progress->quizzescompleted += 1;
        $progress->lastquizid = (int)$quiz->id;
        $progress->currentlevel = self::calculate_level($progress->totalpoints);
        $progress->timemodified = time();

        $DB->update_record('local_ucatest_progress', $progress);

        $log = (object)[
            'userid' => $userid,
            'quizid' => (int)$quiz->id,
            'attemptid' => $attemptid,
            'actiontype' => 'quiz_completed',
            'scorepercent' => $percentage,
            'pointsawarded' => $points,
            'description' => 'Quiz completado: ' . format_string($quiz->name),
            'timecreated' => time(),
        ];

        $DB->insert_record('local_ucatest_pointslog', $log);
        self::evaluate_badges($userid, $percentage);
    }

    public static function calculate_level(int $totalpoints): string {
        if ($totalpoints >= 500) {
            return 'Experto';
        } else if ($totalpoints >= 300) {
            return 'Avanzado';
        } else if ($totalpoints >= 150) {
            return 'Intermedio';
        } else if ($totalpoints >= 50) {
            return 'Explorador';
        }

        return 'Inicial';
    }

    public static function get_progress_for_user(int $userid): \stdClass {
        global $DB;

        $progress = $DB->get_record('local_ucatest_progress', ['userid' => $userid]);

        if (!$progress) {
            return (object)[
                'userid' => $userid,
                'totalpoints' => 0,
                'currentlevel' => 'Inicial',
                'quizzescompleted' => 0,
                'lastquizid' => 0,
                'timemodified' => 0,
            ];
        }

        return $progress;
    }

    public static function get_recent_logs_for_user(int $userid, int $limit = 10): array {
        global $DB;

        return $DB->get_records('local_ucatest_pointslog', ['userid' => $userid], 'timecreated DESC', '*', 0, $limit);
    }

    public static function get_level_definitions(): array {
        return [
            ['name' => 'Inicial', 'min' => 0, 'max' => 49],
            ['name' => 'Explorador', 'min' => 50, 'max' => 149],
            ['name' => 'Intermedio', 'min' => 150, 'max' => 299],
            ['name' => 'Avanzado', 'min' => 300, 'max' => 499],
            ['name' => 'Experto', 'min' => 500, 'max' => null],
        ];
    }

    public static function get_next_level_info(int $totalpoints): \stdClass {
        $levels = self::get_level_definitions();

        foreach ($levels as $index => $level) {
            $max = $level['max'];

            if ($max === null || $totalpoints <= $max) {
                $next = $levels[$index + 1] ?? null;

                $rangemin = $level['min'];
                $rangemax = $max ?? $totalpoints;
                $progresspercent = 100;
                $remaining = 0;
                $nextname = 'Nivel máximo alcanzado';

                if ($next) {
                    $remaining = max(0, $next['min'] - $totalpoints);
                    $nextname = $next['name'];

                    $range = max(1, ($rangemax - $rangemin + 1));
                    $progressinside = max(0, $totalpoints - $rangemin);
                    $progresspercent = min(100, round(($progressinside / $range) * 100));
                }

                return (object)[
                    'currentlevel' => $level['name'],
                    'nextlevel' => $nextname,
                    'remainingpoints' => $remaining,
                    'progresspercent' => $progresspercent,
                ];
            }
        }

        return (object)[
            'currentlevel' => 'Inicial',
            'nextlevel' => 'Explorador',
            'remainingpoints' => 50,
            'progresspercent' => 0,
        ];
    }

    public static function get_feedback_message(float $percentage, int $pointsawarded): string {
        if ($percentage >= 90) {
            return '¡Excelente trabajo! Tu desempeño fue sobresaliente y obtuviste una bonificación alta.';
        } else if ($percentage >= 70) {
            return '¡Buen trabajo! Vas por buen camino. Sigue practicando para alcanzar un nivel más alto.';
        } else if ($percentage > 0) {
            return 'Buen intento. La práctica constante te ayudará a mejorar tus resultados en los próximos quizzes.';
        }

        if ($pointsawarded > 0) {
            return 'Has avanzado en UCATEST. Sigue resolviendo quizzes para acumular más puntos.';
        }

        return 'Aún no tienes actividad suficiente para generar retroalimentación gamificada.';
    }

    public static function get_latest_feedback_for_user(int $userid): \stdClass {
        $progress = self::get_progress_for_user($userid);
        $nextlevelinfo = self::get_next_level_info((int)$progress->totalpoints);
        $logs = self::get_recent_logs_for_user($userid, 1);

        if (!$logs) {
            return (object)[
                'hasfeedback' => false,
                'title' => 'Sin actividad reciente',
                'description' => 'Aún no has completado quizzes con registro gamificado.',
                'pointsawarded' => 0,
                'scorepercent' => 0,
                'message' => 'Completa un quiz para comenzar a recibir retroalimentación gamificada.',
                'currentlevel' => $nextlevelinfo->currentlevel,
                'nextlevel' => $nextlevelinfo->nextlevel,
                'remainingpoints' => $nextlevelinfo->remainingpoints,
                'progresspercent' => $nextlevelinfo->progresspercent,
            ];
        }

        $latest = reset($logs);

        return (object)[
            'hasfeedback' => true,
            'title' => $latest->description,
            'description' => 'Último intento registrado en el sistema de gamificación.',
            'pointsawarded' => (int)$latest->pointsawarded,
            'scorepercent' => (float)$latest->scorepercent,
            'message' => self::get_feedback_message((float)$latest->scorepercent, (int)$latest->pointsawarded),
            'currentlevel' => $nextlevelinfo->currentlevel,
            'nextlevel' => $nextlevelinfo->nextlevel,
            'remainingpoints' => $nextlevelinfo->remainingpoints,
            'progresspercent' => $nextlevelinfo->progresspercent,
        ];
    }

        public static function get_recommended_quiz_for_user(int $userid): ?\stdClass {
        global $DB;

        // 1. Buscar quizzes visibles que el usuario NO haya intentado.
        $sql = "SELECT q.id, q.name, q.course, c.fullname AS coursename, q.timelimit
                  FROM {quiz} q
                  JOIN {course} c ON c.id = q.course
                  JOIN {course_modules} cm ON cm.instance = q.id
                  JOIN {modules} m ON m.id = cm.module
                WHERE m.name = 'quiz'
                  AND q.course <> 1
                   AND cm.visible = 1
                   AND q.id NOT IN (
                        SELECT qa.quiz
                          FROM {quiz_attempts} qa
                         WHERE qa.userid = :userid1
                   )
              ORDER BY q.course ASC, q.name ASC";

        $notattempted = $DB->get_records_sql($sql, ['userid1' => $userid], 0, 1);

        if ($notattempted) {
            $quiz = reset($notattempted);

            return (object)[
                'type' => 'new',
                'quizid' => $quiz->id,
                'name' => $quiz->name,
                'coursename' => $quiz->coursename,
                'timelimit' => (int)$quiz->timelimit,
                'reason' => 'Te recomendamos este quiz porque aún no lo has intentado.',
                'url' => new \moodle_url('/mod/quiz/view.php', ['id' => self::get_coursemodule_id($quiz->id)]),
            ];
        }

        // 2. Si ya intentó todos, recomendar el quiz con menor porcentaje.
        $sql = "SELECT q.id, q.name, q.course, c.fullname AS coursename, q.timelimit,
                       MIN(
                           CASE 
                               WHEN q.grade > 0 THEN (qa.sumgrades / q.grade) * 100
                               ELSE 0
                           END
                       ) AS minpercentage
                  FROM {quiz} q
                  JOIN {course} c ON c.id = q.course
                  JOIN {quiz_attempts} qa ON qa.quiz = q.id
                 WHERE qa.userid = :userid2
                   AND q.course <> 1
              GROUP BY q.id, q.name, q.course, c.fullname, q.timelimit
              ORDER BY minpercentage ASC, q.name ASC";

        $attempted = $DB->get_records_sql($sql, ['userid2' => $userid], 0, 1);

        if ($attempted) {
            $quiz = reset($attempted);

            return (object)[
                'type' => 'reinforcement',
                'quizid' => $quiz->id,
                'name' => $quiz->name,
                'coursename' => $quiz->coursename,
                'timelimit' => (int)$quiz->timelimit,
                'reason' => 'Te recomendamos reforzar este quiz porque es el que presenta tu desempeño más bajo.',
                'url' => new \moodle_url('/mod/quiz/view.php', ['id' => self::get_coursemodule_id($quiz->id)]),
            ];
        }

        return null;
    }

    public static function get_coursemodule_id(int $quizid): int {
        global $DB;

        $sql = "SELECT cm.id
                  FROM {course_modules} cm
                  JOIN {modules} m ON m.id = cm.module
                 WHERE m.name = 'quiz'
                   AND cm.instance = :quizid";

        return (int)$DB->get_field_sql($sql, ['quizid' => $quizid]);
    }

    public static function format_time_limit(int $seconds): string {
        if (empty($seconds)) {
            return 'Sin límite';
        }

        $minutes = floor($seconds / 60);

        if ($minutes < 60) {
            return $minutes . ' min';
        }

        $hours = floor($minutes / 60);
        $remainingminutes = $minutes % 60;

        if ($remainingminutes > 0) {
            return $hours . ' h ' . $remainingminutes . ' min';
        }

        return $hours . ' h';
    }

    public static function evaluate_badges(int $userid, float $percentage): void {
        $progress = self::get_progress_for_user($userid);

        // Primer paso.
        if ((int)$progress->quizzescompleted >= 1) {
            self::award_badge(
                $userid,
                'primer_paso',
                'Primer paso',
                'Has completado tu primer quiz en UCATEST.'
            );
        }

        // Explorador.
        if ((int)$progress->quizzescompleted >= 3) {
            self::award_badge(
                $userid,
                'explorador',
                'Explorador',
                'Has completado al menos 3 quizzes en UCATEST.'
            );
        }

        // Buen desempeño.
        if ($percentage >= 90) {
            self::award_badge(
                $userid,
                'buen_desempeno',
                'Buen desempeño',
                'Obtuviste un resultado igual o superior al 90% en un quiz.'
            );
        }

        // Constante.
        if ((int)$progress->totalpoints >= 50) {
            self::award_badge(
                $userid,
                'constante',
                'Constante',
                'Has acumulado al menos 50 puntos en UCATEST.'
            );
        }
    }

    public static function award_badge(int $userid, string $badgecode, string $badgename, string $description): void {
        global $DB;

        $exists = $DB->record_exists('local_ucatest_badges', [
            'userid' => $userid,
            'badgecode' => $badgecode
        ]);

        if ($exists) {
            return;
        }

        $badge = (object)[
            'userid' => $userid,
            'badgecode' => $badgecode,
            'badgename' => $badgename,
            'description' => $description,
            'timeawarded' => time(),
        ];

        $DB->insert_record('local_ucatest_badges', $badge);
    }

    public static function get_badges_for_user(int $userid): array {
        global $DB;

        return $DB->get_records('local_ucatest_badges', ['userid' => $userid], 'timeawarded DESC');
    }

public static function count_badges_for_user(int $userid): int {
        global $DB;

        return $DB->count_records('local_ucatest_badges', ['userid' => $userid]);
    }

    public static function get_ranking(int $limit = 10): array {
        global $DB;

        $sql = "SELECT p.userid, p.totalpoints, p.currentlevel, p.quizzescompleted,
                       u.firstname, u.lastname
                  FROM {local_ucatest_progress} p
                  JOIN {user} u ON u.id = p.userid
                 ORDER BY p.totalpoints DESC, p.quizzescompleted DESC, u.firstname ASC, u.lastname ASC";

        return $DB->get_records_sql($sql, null, 0, $limit);
    }

    public static function get_user_ranking_position(int $userid): int {
        $ranking = self::get_ranking(1000);
        $position = 1;

        foreach ($ranking as $row) {
            if ((int)$row->userid === $userid) {
                return $position;
            }
            $position++;
        }

        return 0;
    }

    public static function get_user_display_name(\stdClass $user): string {
        $fullname = trim(($user->firstname ?? '') . ' ' . ($user->lastname ?? ''));
        return $fullname !== '' ? $fullname : 'Usuario';
    }

    public static function count_available_quizzes_for_user(int $userid): int {
        global $DB;

        $sql = "SELECT COUNT(DISTINCT q.id)
                  FROM {quiz} q
                  JOIN {course_modules} cm ON cm.instance = q.id
                  JOIN {modules} m ON m.id = cm.module
                 WHERE m.name = 'quiz'
                   AND cm.visible = 1
                   AND q.course <> 1";

        return (int)$DB->count_records_sql($sql);
    }

    public static function get_dashboard_data(int $userid): \stdClass {
        $progress = self::get_progress_for_user($userid);
        $badgecount = self::count_badges_for_user($userid);
        $rankingposition = self::get_user_ranking_position($userid);
        $availablequizzes = self::count_available_quizzes_for_user($userid);
        $recommendedquiz = self::get_recommended_quiz_for_user($userid);

        return (object)[
            'points' => (int)$progress->totalpoints,
            'level' => $progress->currentlevel,
            'badges' => (int)$badgecount,
            'rankingposition' => $rankingposition > 0 ? 'Top ' . $rankingposition : 'Sin posición',
            'availablequizzes' => $availablequizzes,
            'recommendedquiz' => $recommendedquiz,
        ];
    }

        public static function get_badge_definitions(): array {
    return [
        'primer_paso' => [
            'name' => 'Primer paso',
            'description' => 'Has completado tu primer quiz en UCATEST.',
            'howto' => 'Completa 1 quiz.',
            'icon' => '/local/ucatest/pix/badges/primer_paso.png',
        ],
        'explorador' => [
            'name' => 'Explorador',
            'description' => 'Has completado al menos 3 quizzes.',
            'howto' => 'Completa 3 quizzes.',
            'icon' => '/local/ucatest/pix/badges/explorador.png',
        ],
        'buen_desempeno' => [
            'name' => 'Buen desempeño',
            'description' => 'Obtuviste 90% o más en un quiz.',
            'howto' => 'Obtén un puntaje igual o superior al 90% en un quiz.',
            'icon' => '/local/ucatest/pix/badges/buen_desempeno.png',
        ],
        'constante' => [
            'name' => 'Constante',
            'description' => 'Has acumulado al menos 50 puntos.',
            'howto' => 'Acumula 50 puntos en UCATEST.',
            'icon' => '/local/ucatest/pix/badges/constante.png',
        ],
    ];
}

    public static function get_badge_catalog_for_user(int $userid): array {
        global $DB;

        $definitions = self::get_badge_definitions();
        $earnedrecords = $DB->get_records('local_ucatest_badges', ['userid' => $userid]);

        $earnedbycode = [];
        foreach ($earnedrecords as $record) {
            $earnedbycode[$record->badgecode] = $record;
        }

        $badges = [];

        foreach ($definitions as $code => $definition) {
            $earned = $earnedbycode[$code] ?? null;

            $badges[] = (object)[
                'badgecode' => $code,
                'name' => $definition['name'],
                'description' => $definition['description'],
                'howto' => $definition['howto'],
                'icon' => $definition['icon'],
                'unlocked' => !empty($earned),
                'timeawarded' => $earned ? $earned->timeawarded : 0,
            ];
        }

        return $badges;
    }

}