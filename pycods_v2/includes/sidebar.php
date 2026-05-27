<?php
$pagina_actual = basename($_SERVER['PHP_SELF']);
$usuario_sidebar = $_SESSION['usuario'] ?? [];
$xp_actual = $usuario_sidebar['xp'] ?? 0;
$xp_siguiente = ($usuario_sidebar['nivel'] ?? 1) * 100;
$porcentaje_xp = min(100, round(($xp_actual / $xp_siguiente) * 100));
?>

<div class="sidebar">
    <div class="logo-area">
        <div class="logo-icon">🚀</div>
        <h2>PYCODS</h2>
        <p>Aprende jugando</p>
    </div>

    <?php if(!empty($usuario_sidebar)): ?>
    <div class="sidebar-profile">
        <div class="avatar">🧑‍💻</div>
        <div class="nombre"><?= htmlspecialchars($usuario_sidebar['nombre']) ?></div>
        <div class="nivel-badge">Nivel <?= $usuario_sidebar['nivel'] ?? 1 ?></div>
        <div class="sidebar-xp">
            <?= $xp_actual ?> / <?= $xp_siguiente ?> XP
            <div class="sidebar-xp-bar">
                <div class="sidebar-xp-fill" style="width:<?= $porcentaje_xp ?>%"></div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <ul>
        <li>
            <a href="/pycods_v2/dashboard.php" class="<?= $pagina_actual=='dashboard.php'?'active':'' ?>">
                <span class="icon">🏠</span> Dashboard
            </a>
        </li>
        <li>
            <a href="/pycods_v2/ejercicios/variables.php" class="<?= in_array($pagina_actual,['variables.php','condicionales.php','bucles.php'])?'active':'' ?>">
                <span class="icon">💻</span> Ejercicios
            </a>
        </li>
        <li>
            <a href="/pycods_v2/juegos/memoria.php" class="<?= $pagina_actual=='memoria.php'?'active':'' ?>">
                <span class="icon">🎮</span> Juegos
            </a>
        </li>
        <li>
            <a href="/pycods_v2/ejercicios/mounstro.php" class="<?= $pagina_actual=='mounstro.php'?'active':'' ?>">
                <span class="icon">👾</span> Mi Monstruo
            </a>
        </li>
        <li>
            <a href="/pycods_v2/logout.php">
                <span class="icon">🚪</span> Cerrar sesión
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        © 2024 PyCods
    </div>
</div>
