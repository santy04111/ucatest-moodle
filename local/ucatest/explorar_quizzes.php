<?php
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');
require_once($CFG->dirroot . '/course/lib.php');

require_login();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/ucatest/explorar_quizzes.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Explorar quizzes');
$PAGE->set_heading('Explorar quizzes');

$search = optional_param('search', '', PARAM_TEXT);
$coursefilter = optional_param('course', 0, PARAM_INT);

$quizzes = local_ucatest_get_real_quizzes_for_user($USER->id);

if (!empty($search)) {
    $quizzes = array_filter($quizzes, function($quiz) use ($search) {
        $text = core_text::strtolower(
            $quiz['title'] . ' ' . $quiz['course'] . ' ' . $quiz['topic']
        );
        return strpos($text, core_text::strtolower($search)) !== false;
    });
}

if (!empty($coursefilter)) {
    $quizzes = array_filter($quizzes, function($quiz) use ($coursefilter) {
        return (int)$quiz['courseid'] === (int)$coursefilter;
    });
}

$usercourses = enrol_get_my_courses(['id', 'fullname'], 'fullname ASC');

echo $OUTPUT->header();
?>

<div class="container-fluid mt-4">
    <div class="mb-4 p-4 rounded" style="background:#0b2454; color:white;">
        <h1>Explorar quizzes</h1>
        <p>Encuentra evaluaciones voluntarias para reforzar tus conocimientos por curso o tema.</p>
    </div>

    <form method="get" class="mb-4 p-3 rounded" style="background:#0b2454;">
        <div style="display:flex; gap:16px; flex-wrap:wrap;">
            <input
                type="text"
                name="search"
                value="<?php echo s($search); ?>"
                placeholder="Buscar por nombre o tema"
                style="flex:2; min-width:260px; padding:12px; border-radius:12px; border:1px solid #35507f; background:#132f63; color:white;"
            >

            <select
                name="course"
                style="flex:1; min-width:220px; padding:12px; border-radius:12px; border:1px solid #35507f; background:#132f63; color:white;"
            >
                <option value="0">Todos los cursos</option>
                <?php foreach ($usercourses as $course): ?>
                    <option value="<?php echo (int)$course->id; ?>" <?php echo ((int)$coursefilter === (int)$course->id) ? 'selected' : ''; ?>>
                        <?php echo format_string($course->fullname); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-primary">Filtrar</button>
        </div>
    </form>

    <div class="table-responsive" style="margin-top:12px;">
    <table style="width:100%; border-collapse:collapse; color:white; background:transparent;">
        <thead>
            <tr style="background:rgba(255,255,255,0.08);">
                <th style="color:#dbe7ff; padding:14px; text-align:left; border:none;">Título</th>
                <th style="color:#dbe7ff; padding:14px; text-align:left; border:none;">Curso</th>
                <th style="color:#dbe7ff; padding:14px; text-align:left; border:none;">Tema</th>
                <th style="color:#dbe7ff; padding:14px; text-align:left; border:none;">Preguntas</th>
                <th style="color:#dbe7ff; padding:14px; text-align:left; border:none;">Tiempo</th>
                <th style="color:#dbe7ff; padding:14px; text-align:left; border:none;">Acción</th>
            </tr>
        </thead>
        <tbody>
                <?php if (!empty($quizzes)): ?>
    <?php foreach ($quizzes as $quiz): ?>
        <tr style="background:rgba(255,255,255,0.03); border-top:1px solid rgba(255,255,255,0.08);">
            <td style="color:white; padding:14px; border:none;">
                <?php echo s($quiz['title']); ?>
            </td>
            <td style="color:white; padding:14px; border:none;">
                <?php echo s($quiz['course']); ?>
            </td>
            <td style="color:white; padding:14px; border:none;">
                <?php echo s($quiz['topic']); ?>
            </td>
            <td style="color:white; padding:14px; border:none;">
                <?php echo (int)$quiz['questions']; ?>
            </td>
            <td style="color:white; padding:14px; border:none;">
                <?php echo s($quiz['timelabel']); ?>
            </td>
            <td style="color:white; padding:14px; border:none;">
                <a href="<?php echo s($quiz['url']); ?>" class="btn btn-primary">
                    Empezar
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr style="background:rgba(255,255,255,0.03);">
        <td colspan="6" style="color:white; padding:14px; border:none;">
            No se encontraron quizzes disponibles.
        </td>
    </tr>
<?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
echo $OUTPUT->footer();