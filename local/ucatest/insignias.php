<?php
require_once(__DIR__ . '/../../config.php');

require_login();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/ucatest/insignias.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Mis insignias');
$PAGE->set_heading('Mis insignias');

$badges = \local_ucatest\local\gamification_service::get_badge_catalog_for_user($USER->id);

echo $OUTPUT->header();
?>

<div class="container-fluid mt-4">
    <div class="mb-4 p-4 rounded" style="background:#0b2454; color:white;">
        <h1>Mis insignias</h1>
        <p>Consulta los logros que has desbloqueado dentro de UCATEST.</p>
    </div>

    <div class="p-3 rounded" style="background:#0b2454; color:white;">
        <?php if ($badges): ?>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:16px;">
                <?php foreach ($badges as $badge): ?>
    <div style="
        background: <?php echo $badge->unlocked ? 'rgba(255,255,255,0.06)' : 'rgba(255,255,255,0.03)'; ?>;
        border: 1px solid <?php echo $badge->unlocked ? 'rgba(47,128,255,0.35)' : 'rgba(255,255,255,0.08)'; ?>;
        border-radius: 18px;
        padding: 20px;
        min-height: 260px;
        color: white;
    ">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <div>
    <img 
        src="<?php echo s($badge->icon); ?>" 
        alt="<?php echo s($badge->name); ?>"
        style="
            width:72px;
            height:72px;
            object-fit:contain;
            filter: <?php echo $badge->unlocked ? 'none' : 'grayscale(100%) opacity(0.45)'; ?>;
        "
    >
</div>

            <div style="
                padding:6px 12px;
                border-radius:999px;
                font-size:13px;
                font-weight:600;
                background: <?php echo $badge->unlocked ? 'rgba(47,128,255,0.18)' : 'rgba(255,255,255,0.08)'; ?>;
                color: <?php echo $badge->unlocked ? '#8ec5ff' : '#c7d6f3'; ?>;
            ">
                <?php echo $badge->unlocked ? 'Desbloqueada' : 'Bloqueada'; ?>
            </div>
        </div>

        <h4 style="margin-bottom:10px;">
            <?php echo s($badge->name); ?>
        </h4>

        <p style="opacity:.92; margin-bottom:14px;">
            <?php echo s($badge->description); ?>
        </p>

        <div style="
            background:rgba(255,255,255,0.04);
            border-radius:12px;
            padding:12px;
            margin-bottom:14px;
        ">
            <div style="font-weight:700; margin-bottom:6px;">Cómo obtenerla</div>
            <div style="opacity:.9;">
                <?php echo s($badge->howto); ?>
            </div>
        </div>

        <?php if ($badge->unlocked): ?>
            <div style="font-size:14px; color:#cfe2ff;">
                Obtenida el <?php echo userdate($badge->timeawarded, '%d/%m/%Y %H:%M'); ?>
            </div>
        <?php else: ?>
            <div style="font-size:14px; color:#9fb3d9;">
                Aún no desbloqueada
            </div>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="background:rgba(255,255,255,0.04); border-radius:12px; padding:16px;">
                Aún no has obtenido insignias. Sigue completando quizzes para desbloquearlas.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
echo $OUTPUT->footer();