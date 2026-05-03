<?php
require_once(__DIR__ . '/../../config.php');

require_login();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/ucatest/ranking.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Ranking');
$PAGE->set_heading('Ranking');

$ranking = \local_ucatest\local\gamification_service::get_ranking(10);
$userposition = \local_ucatest\local\gamification_service::get_user_ranking_position($USER->id);
$userprogress = \local_ucatest\local\gamification_service::get_progress_for_user($USER->id);

echo $OUTPUT->header();
?>

<div class="container-fluid mt-4">
    <div class="mb-4 p-4 rounded" style="background:#0b2454; color:white;">
        <h1>Ranking</h1>
        <p>Consulta la clasificación de usuarios según sus puntos acumulados en UCATEST.</p>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="p-3 rounded" style="background:#0b2454; color:white;">
                <h4>Tu posición</h4>
                <div style="font-size:32px; font-weight:700;">
                    <?php echo $userposition > 0 ? 'Top ' . (int)$userposition : 'Sin posición'; ?>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="p-3 rounded" style="background:#0b2454; color:white;">
                <h4>Tus puntos</h4>
                <div style="font-size:32px; font-weight:700;"><?php echo (int)$userprogress->totalpoints; ?></div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="p-3 rounded" style="background:#0b2454; color:white;">
                <h4>Tu nivel</h4>
                <div style="font-size:32px; font-weight:700;"><?php echo s($userprogress->currentlevel); ?></div>
            </div>
        </div>
    </div>

    <div class="p-3 rounded" style="background:#0b2454; color:white;">
        <h3>Top 10 de UCATEST</h3>
        <div class="table-responsive" style="margin-top:12px;">
            <table style="width:100%; border-collapse:collapse; color:white; background:transparent;">
                <thead>
                    <tr style="background:rgba(255,255,255,0.08);">
                        <th style="color:#dbe7ff; padding:14px; text-align:left;">Posición</th>
                        <th style="color:#dbe7ff; padding:14px; text-align:left;">Usuario</th>
                        <th style="color:#dbe7ff; padding:14px; text-align:left;">Puntos</th>
                        <th style="color:#dbe7ff; padding:14px; text-align:left;">Nivel</th>
                        <th style="color:#dbe7ff; padding:14px; text-align:left;">Quizzes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($ranking): ?>
                        <?php $position = 1; ?>
                        <?php foreach ($ranking as $row): ?>
                            <tr style="background:rgba(255,255,255,0.03); border-top:1px solid rgba(255,255,255,0.08);">
                                <td style="color:white; padding:14px;"><?php echo $position; ?></td>
                                <td style="color:white; padding:14px;">
                                    <?php echo s(\local_ucatest\local\gamification_service::get_user_display_name($row)); ?>
                                    <?php if ((int)$row->userid === (int)$USER->id): ?>
                                        <span style="margin-left:8px; font-size:12px; opacity:.8;">(Tú)</span>
                                    <?php endif; ?>
                                </td>
                                <td style="color:white; padding:14px;"><?php echo (int)$row->totalpoints; ?></td>
                                <td style="color:white; padding:14px;"><?php echo s($row->currentlevel); ?></td>
                                <td style="color:white; padding:14px;"><?php echo (int)$row->quizzescompleted; ?></td>
                            </tr>
                            <?php $position++; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr style="background:rgba(255,255,255,0.03);">
                            <td colspan="5" style="color:white; padding:14px;">
                                Aún no hay datos suficientes para mostrar el ranking.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
echo $OUTPUT->footer();