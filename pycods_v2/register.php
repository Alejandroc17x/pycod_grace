<?php
session_start();
include 'config/db.php';

$error = '';

if(isset($_POST['register'])){
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Verificar si ya existe
    $check = mysqli_query($conn, "SELECT id FROM usuarios WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $error = 'Ese correo ya está registrado.';
    } else {
        $sql = "INSERT INTO usuarios(nombre, email, password) VALUES('$nombre','$email','$password')";
        if(mysqli_query($conn, $sql)){
            header("Location: login.php?registered=1");
            exit;
        } else {
            $error = 'Error al registrar. Intenta de nuevo.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="logo-emoji">🎮</div>
            <h2>Crear cuenta</h2>
            <p>Únete y empieza a aprender Python</p>
        </div>

        <?php if($error): ?>
            <div class="alert-error">⚠️ <?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="form-label">Tu nombre</label>
                <input type="text" name="nombre" class="form-control" placeholder="Samuel" required>
            </div>
            <div class="form-group">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="email" class="form-control" placeholder="tu@correo.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres" required minlength="6">
            </div>
            <button name="register" class="auth-btn">Registrarse 🚀</button>
        </form>

        <div class="auth-link">
            ¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
