<?php
session_start();
include 'config/db.php';

$error = '';

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE email='$email'";
    $resultado = mysqli_query($conn, $sql);

    if(mysqli_num_rows($resultado) > 0){
        $usuario = mysqli_fetch_assoc($resultado);
        if(password_verify($password, $usuario['password'])){
            // Actualizar racha
            $hoy = date('Y-m-d');
            $ultima = date('Y-m-d', strtotime($usuario['fecha_registro']));
            $nueva_racha = $usuario['racha'] + 1;
            mysqli_query($conn, "UPDATE usuarios SET racha=$nueva_racha WHERE id={$usuario['id']}");
            $usuario['racha'] = $nueva_racha;

            $_SESSION['usuario'] = $usuario;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = 'Contraseña incorrecta.';
        }
    } else {
        $error = 'No existe una cuenta con ese correo.';
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="logo-emoji">🚀</div>
            <h2>Bienvenido a PYCODS</h2>
            <p>Aprende Python jugando</p>
        </div>

        <?php if($error): ?>
            <div class="alert-error">⚠️ <?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="email" class="form-control" placeholder="tu@correo.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button name="login" class="auth-btn">Iniciar Sesión 🚀</button>
        </form>

        <div class="auth-link">
            ¿No tienes cuenta? <a href="register.php">Regístrate gratis</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
