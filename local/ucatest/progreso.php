<?php
require_once(__DIR__ . '/../../config.php');

require_login();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/ucatest/progreso.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Mi progreso');
$PAGE->set_heading('Mi progreso');

$progress = \local_ucatest\local\gamification_service::get_progress_for_user($USER->id);
$logs = \local_ucatest\local\gamification_service::get_recent_logs_for_user($USER->id, 10);
$feedback = \local_ucatest\local\gamification_service::get_latest_feedback_for_user($USER->id);
$recommendedquiz = \local_ucatest\local\gamification_service::get_recommended_quiz_for_user($USER->id);
$badgecount = \local_ucatest\local\gamification_service::count_badges_for_user($USER->id);

echo $OUTPUT->header();
?>

<div class="container-fluid mt-4">
    <div class="mb-4 p-4 rounded" style="background:#0b2454; color:white;">
        <h1>Mi progreso</h1>
        <p>Consulta tus puntos, nivel actual y actividad reciente en UCATEST.</p>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="p-3 rounded" style="background:#0b2454; color:white;">
                <h4>Puntos acumulados</h4>
                <div style="font-size:32px; font-weight:700;"><?php echo (int)$progress->totalpoints; ?></div>
            </div>
        </div>

	<div class="mb-3 p-3 rounded" style="background:#0b2454; color:white;">
    <h3>Insignias</h3>
    <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-top:12px;">
        <div>
            <div style="font-size:16px; opacity:.9;">Insignias obtenidas</div>
            <div style="font-size:32px; font-weight:700;"><?php echo (int)$badgecount; ?></div>
        </div>
        <div>
            <a href="/local/ucatest/insignias.php" class="btn btn-primary">Ver insignias</a>
        </div>
    </div>
</div>
	
        <div class="col-md-4 mb-3">
            <div class="p-3 rounded" style="background:#0b2454; color:white;">
                <h4>Nivel actual</h4>
                <div style="font-size:32px; font-weight:700;"><?php echo s($progress->currentlevel); ?></div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="p-3 rounded" style="background:#0b2454; color:white;">
                <h4>Quizzes completados</h4>
                <div style="font-size:32px; font-weight:700;"><?php echo (int)$progress->quizzescompleted; ?></div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="p-3 rounded" style="background:#0b2454; color:white; min-height: 220px;">
                <h3>Último resultado gamificado</h3>
                <p style="margin-bottom:8px;"><strong><?php echo s($feedback->title); ?></strong></p>
                <p style="opacity:.85;"><?php echo s($feedback->description); ?></p>

                <div style="margin-top:16px;">
                    <p><strong>Puntos ganados:</strong> <?php echo (int)$feedback->pointsawarded; ?></p>
                    <p><strong>Resultado:</strong> <?php echo s($feedback->scorepercent); ?>%</p>
                </div>

                <div style="margin-top:16px; padding:12px; border-radius:12px; background:rgba(255,255,255,0.08);">
                    <?php echo s($feedback->message); ?>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="p-3 rounded" style="background:#0b2454; color:white; min-height: 220px;">
                <h3>Avance al siguiente nivel</h3>
                <p><strong>Nivel actual:</strong> <?php echo s($feedback->currentlevel); ?></p>
                <p><strong>Siguiente nivel:</strong> <?php echo s($feedback->nextlevel); ?></p>
                <p><strong>Puntos faltantes:</strong> <?php echo (int)$feedback->remainingpoints; ?></p>

                <div style="margin-top:18px;">
                    <div style="height:18px; background:rgba(255,255,255,0.12); border-radius:999px; overflow:hidden;">
                        <div style="height:18px; width:<?php echo (int)$feedback->progresspercent; ?>%; background:#2f80ff;"></div>
                    </div>
                    <div style="margin-top:8px; font-size:14px; opacity:.9;">
                        Progreso dentro del nivel: <?php echo (int)$feedback->progresspercent; ?>%
                    </div>
                </div>
            </div>
        </div>
    </div>

	<?php if ($recommendedquiz): ?>
    <div class="mb-3 p-3 rounded" style="background:#0b2454; color:white;">
        <h3>Recomendado para ti</h3>
        <div style="background:rgba(255,255,255,0.04); border-radius:16px; padding:18px; margin-top:12px;">
            <h4 style="margin-bottom:10px;"><?php echo s($recommendedquiz->name); ?></h4>
            <p style="margin-bottom:8px;"><strong>Curso:</strong> <?php echo s($recommendedquiz->coursename); ?></p>
            <p style="margin-bottom:8px;"><strong>Tiempo estimado:</strong>
                <?php echo s(\local_ucatest\local\gamification_service::format_time_limit((int)$recommendedquiz->timelimit)); ?>
            </p>
            <p style="margin-bottom:16px;"><?php echo s($recommendedquiz->reason); ?></p>

            <a class="btn btn-primary" href="<?php echo $recommendedquiz->url; ?>">
                Empezar ahora
            </a>
        </div>
    </div>
<?php endif; ?>


   <div class="p-3 rounded" style="background:#0b2454; color:white;">
    <h3>Actividad reciente</h3>
    <div class="table-responsive" style="margin-top:12px;">
        <table style="width:100%; border-collapse:collapse; color:white; background:transparent;">
            <thead>
                <tr style="background:rgba(255,255,255,0.08);">
                    <th style="color:#dbe7ff; padding:14px; text-align:left; border:none;">Fecha</th>
                    <th style="color:#dbe7ff; padding:14px; text-align:left; border:none;">Acción</th>
                    <th style="color:#dbe7ff; padding:14px; text-align:left; border:none;">%</th>
                    <th style="color:#dbe7ff; padding:14px; text-align:left; border:none;">Puntos</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($logs): ?>
                    <?php foreach ($logs as $log): ?>
                        <tr style="background:rgba(255,255,255,0.03); border-top:1px solid rgba(255,255,255,0.08);">
                            <td style="color:white; padding:14px; border:none;">
                                <?php echo userdate($log->timecreated, '%d/%m/%Y %H:%M'); ?>
                            </td>
                            <td style="color:white; padding:14px; border:none;">
                                <?php echo s($log->description); ?>
                            </td>
                            <td style="color:white; padding:14px; border:none;">
                                <?php echo s($log->scorepercent); ?>%
                            </td>
                            <td style="color:white; padding:14px; border:none;">
                                <?php echo (int)$log->pointsawarded; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr style="background:rgba(255,255,255,0.03);">
                        <td colspan="4" style="color:white; padding:14px; border:none;">
                            Aún no tienes actividad gamificada registrada.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
echo $OUTPUT->footer();