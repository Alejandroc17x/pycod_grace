<?php
include 'includes/auth.php';
include 'config/db.php';

$usuario = $_SESSION['usuario'];
$id = $usuario['id'];

// Recargar datos frescos desde BD
$res = mysqli_query($conn, "SELECT * FROM usuarios WHERE id=$id");
$usuario = mysqli_fetch_assoc($res);
$_SESSION['usuario'] = $usuario;

// Actividad reciente (progreso)
$actividad = mysqli_query($conn, "
    SELECT p.fecha, e.titulo, e.xp
    FROM progreso p
    JOIN ejercicios e ON p.ejercicio_id = e.id
    WHERE p.usuario_id = $id AND p.completado = 1
    ORDER BY p.fecha DESC LIMIT 5
");

// XP para siguiente nivel
$xp_siguiente = $usuario['nivel'] * 100;
$porcentaje = min(100, round(($usuario['xp'] / $xp_siguiente) * 100));

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-content">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-left">
            <h1>¡Bienvenido de nuevo, <?= htmlspecialchars($usuario['nombre']) ?>! 🚀</h1>
            <p>Sigue aprendiendo y mejora tus habilidades en Python</p>
        </div>
        <div class="topbar-right">
            <div class="top-badge monedas">🪙 <?= $usuario['monedas'] ?></div>
            <div class="top-badge vidas">❤️ <?= $usuario['vidas'] ?></div>
            <div class="top-badge racha">🔥 <?= $usuario['racha'] ?> días</div>
        </div>
    </div>

    <!-- STATS CARDS -->
    <div class="stats-grid">
        <div class="stats-card bg1">
            <div class="card-icon">👑</div>
            <h5>Nivel</h5>
            <h2><?= $usuario['nivel'] ?></h2>
        </div>
        <div class="stats-card bg2">
            <div class="card-icon">⚡</div>
            <h5>XP Total</h5>
            <h2><?= $usuario['xp'] ?></h2>
        </div>
        <div class="stats-card bg3">
            <div class="card-icon">🪙</div>
            <h5>Monedas</h5>
            <h2><?= $usuario['monedas'] ?></h2>
        </div>
        <div class="stats-card bg4">
            <div class="card-icon">❤️</div>
            <h5>Vidas</h5>
            <h2><?= $usuario['vidas'] ?></h2>
        </div>
    </div>

    <!-- PROGRESO GENERAL -->
    <div class="progress-banner">
        <div>
            <h3>Progreso General</h3>
            <div class="progress-bar-wrap">
                <div class="progress-fill" style="width:<?= $porcentaje ?>%"><?= $porcentaje ?>%</div>
            </div>
            <p class="motivacion">¡Sigue así! Estás haciendo un gran trabajo 🚀</p>
        </div>
        <div class="progress-percent-big"><?= $porcentaje ?>%</div>
    </div>

    <!-- EJERCICIOS -->
    <p class="section-title">Continúa aprendiendo</p>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="exercise-card">
                <div class="ex-icon verde">🟢</div>
                <h4>Variables</h4>
                <p>Aprende a almacenar datos en Python.</p>
                <a href="ejercicios/variables.php" class="btn-game">Continuar →</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="exercise-card">
                <div class="ex-icon morado">🔷</div>
                <h4>Condicionales</h4>
                <p>Aprende a tomar decisiones.</p>
                <a href="ejercicios/condicionales.php" class="btn-game">Comenzar →</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="exercise-card">
                <div class="ex-icon naranja">🔶</div>
                <h4>Bucles</h4>
                <p>Aprende a repetir instrucciones.</p>
                <a href="ejercicios/bucles.php" class="btn-game">Comenzar →</a>
            </div>
        </div>
    

        <div class="col-md-4">
            <div class="exercise-card">
                <div class="ex-icon morado">🧩</div>
                <h4>Ordenar Código</h4>
                <p>
                    Arrastra las líneas para formar
                    un programa correcto.
                </p>
                <a
                    href="ejercicios/arrastrar_codigo.php"
                    class="btn-game"
                >
                    Jugar →
                </a>

            </div>
        </div>
    </div>
    <!-- ACTIVIDAD + RACHA -->
    <div class="row g-3">
        <div class="col-md-8">
            <p class="section-title">Actividad reciente</p>
            <div class="activity-card">
                <?php if(mysqli_num_rows($actividad) > 0): ?>
                    <?php while($act = mysqli_fetch_assoc($actividad)): ?>
                    <div class="activity-item">
                        <div class="act-left">
                            <div class="act-icon">⭐</div>
                            <div>
                                <div style="font-weight:700">Completaste <?= htmlspecialchars($act['titulo']) ?></div>
                                <div class="act-time"><?= date('d/m H:i', strtotime($act['fecha'])) ?></div>
                            </div>
                        </div>
                        <div class="act-xp">+<?= $act['xp'] ?> XP</div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="activity-item">
                        <div class="act-left">
                            <div class="act-icon">🚀</div>
                            <div>¡Completa tu primer ejercicio!</div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-4">
            <p class="section-title">Racha actual</p>
            <div class="racha-card">
                <div class="fuego">🔥</div>
                <div class="dias"><?= $usuario['racha'] ?> días</div>
                <div class="label">Racha de aprendizaje</div>
                <div class="mensaje">¡Sigue así, tú puedes! 💪</div>
            </div>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
