<?php
require_once(__DIR__ . '/../../config.php');

require_login();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/ucatest/inicio.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Inicio UCATEST');
$PAGE->set_heading('Inicio UCATEST');

$dashboard = \local_ucatest\local\gamification_service::get_dashboard_data($USER->id);

echo $OUTPUT->header();
?>

<div class="container-fluid mt-4">
    <div class="mb-4 p-4 rounded" style="background:#0b2454; color:white;">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div style="display:inline-block; padding:8px 18px; border-radius:999px; background:rgba(47,128,255,.18); border:1px solid rgba(47,128,255,.45); margin-bottom:16px;">
                    Bienvenido a UCATEST
                </div>
                <h1 style="font-size:56px; line-height:1.05; margin-bottom:18px;">Refuerza tus conocimientos con quizzes voluntarios</h1>
                <p style="font-size:18px; max-width:900px; opacity:.95;">
                    UCATEST es una plataforma de evaluación voluntaria para estudiantes de Ingeniería de Sistemas y Computación.
                    Practica temas clave, recibe retroalimentación inmediata y mejora tu rendimiento con elementos de gamificación.
                </p>

                <div style="display:flex; gap:14px; flex-wrap:wrap; margin-top:24px;">
                    <a class="btn btn-primary" href="/local/ucatest/explorar_quizzes.php">Explorar quizzes</a>
                    <a class="btn btn-secondary" href="/local/ucatest/progreso.php">Ver mi progreso</a>
                    <a class="btn btn-secondary" href="/local/ucatest/insignias.php">Mis insignias</a>
                    <a class="btn btn-secondary" href="/local/ucatest/ranking.php">Ranking</a>
                </div>
            </div>

            <div class="col-md-4 mt-4 mt-md-0">
                <div style="background:rgba(255,255,255,0.07); border:1px solid rgba(255,255,255,0.08); border-radius:24px; padding:28px;">
                    <h3 style="font-size:24px; margin-bottom:18px;">Tu progreso</h3>
                    <ul style="padding-left:18px; margin:0;">
                        <li style="margin-bottom:12px;"><strong>Nivel actual:</strong> <?php echo s($dashboard->level); ?></li>
                        <li style="margin-bottom:12px;"><strong>Puntos acumulados:</strong> <?php echo (int)$dashboard->points; ?> pts</li>
                        <li style="margin-bottom:12px;"><strong>Insignias obtenidas:</strong> <?php echo (int)$dashboard->badges; ?></li>
                        <li><strong>Ranking personal:</strong> <?php echo s($dashboard->rankingposition); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="p-4 rounded" style="background:#0b2454; color:white;">
                <div style="opacity:.9; margin-bottom:10px;">Quizzes disponibles</div>
                <div style="font-size:42px; font-weight:700;"><?php echo (int)$dashboard->availablequizzes; ?></div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="p-4 rounded" style="background:#0b2454; color:white;">
                <div style="opacity:.9; margin-bottom:10px;">Puntaje actual</div>
                <div style="font-size:42px; font-weight:700;"><?php echo (int)$dashboard->points; ?> pts</div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="p-4 rounded" style="background:#0b2454; color:white;">
                <div style="opacity:.9; margin-bottom:10px;">Insignias obtenidas</div>
                <div style="font-size:42px; font-weight:700;"><?php echo (int)$dashboard->badges; ?></div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="p-4 rounded" style="background:#0b2454; color:white;">
                <div style="opacity:.9; margin-bottom:10px;">Ranking personal</div>
                <div style="font-size:42px; font-weight:700;"><?php echo s($dashboard->rankingposition); ?></div>
            </div>
        </div>
    </div>

    <?php if ($dashboard->recommendedquiz): ?>
        <div class="mb-3 p-3 rounded" style="background:#0b2454; color:white;">
            <h3>Recomendado para ti</h3>
            <div style="background:rgba(255,255,255,0.04); border-radius:16px; padding:18px; margin-top:12px;">
                <h4 style="margin-bottom:10px;"><?php echo s($dashboard->recommendedquiz->name); ?></h4>
                <p style="margin-bottom:8px;"><strong>Curso:</strong> <?php echo s($dashboard->recommendedquiz->coursename); ?></p>
                <p style="margin-bottom:8px;"><strong>Tiempo estimado:</strong>
                    <?php echo s(\local_ucatest\local\gamification_service::format_time_limit((int)$dashboard->recommendedquiz->timelimit)); ?>
                </p>
                <p style="margin-bottom:16px;"><?php echo s($dashboard->recommendedquiz->reason); ?></p>

                <a class="btn btn-primary" href="<?php echo $dashboard->recommendedquiz->url; ?>">
                    Empezar ahora
                </a>
            </div>
        </div>
    <?php endif; ?>

    <div class="mb-3 p-3 rounded" style="background:#0b2454; color:white;">
        <h3>¿Cómo funciona UCATEST?</h3>
        <div class="row mt-3">
            <div class="col-md-4 mb-3">
                <div style="background:rgba(255,255,255,0.04); border-radius:16px; padding:18px; height:100%;">
                    <div style="font-size:28px; font-weight:700; margin-bottom:10px;">1</div>
                    <h4>Explora quizzes</h4>
                    <p>Encuentra evaluaciones por curso, tema o nivel para reforzar tus conocimientos.</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div style="background:rgba(255,255,255,0.04); border-radius:16px; padding:18px; height:100%;">
                    <div style="font-size:28px; font-weight:700; margin-bottom:10px;">2</div>
                    <h4>Responde y aprende</h4>
                    <p>Completa actividades, revisa tu retroalimentación y fortalece los temas que necesitas practicar.</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div style="background:rgba(255,255,255,0.04); border-radius:16px; padding:18px; height:100%;">
                    <div style="font-size:28px; font-weight:700; margin-bottom:10px;">3</div>
                    <h4>Gana puntos e insignias</h4>
                    <p>Avanza de nivel, desbloquea logros y mejora tu posición dentro del ranking de UCATEST.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
echo $OUTPUT->footer();