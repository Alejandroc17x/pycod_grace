<?php
include '../includes/auth.php';
include '../config/db.php';
include '../includes/logros.php';

$usuario = $_SESSION['usuario'];
$id = $usuario['id'];
$mensaje = '';
$mensaje2 = '';
$mensaje3 = '';
$logro1 = $logro2 = $logro3 = null;

if(isset($_POST['completar1'])){
    $check = mysqli_query($conn, "SELECT id FROM progreso WHERE usuario_id=$id AND ejercicio_id=2");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO progreso(usuario_id, ejercicio_id, completado) VALUES($id, 2, 1)");
        mysqli_query($conn, "UPDATE usuarios SET xp=xp+10, monedas=monedas+5 WHERE id=$id");
        $res = mysqli_query($conn, "SELECT * FROM usuarios WHERE id=$id");
        $_SESSION['usuario'] = mysqli_fetch_assoc($res);
        $logro1 = verificarLogros($conn, $id);
        $mensaje = 'ok';
    } else { $mensaje = 'ya'; }
}

if(isset($_POST['completar2'])){
    $check = mysqli_query($conn, "SELECT id FROM progreso WHERE usuario_id=$id AND ejercicio_id=10");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO progreso(usuario_id, ejercicio_id, completado) VALUES($id, 10, 1)");
        mysqli_query($conn, "UPDATE usuarios SET xp=xp+10, monedas=monedas+5 WHERE id=$id");
        $res = mysqli_query($conn, "SELECT * FROM usuarios WHERE id=$id");
        $_SESSION['usuario'] = mysqli_fetch_assoc($res);
        $logro2 = verificarLogros($conn, $id);
        $mensaje2 = 'ok';
    } else { $mensaje2 = 'ya'; }
}

if(isset($_POST['completar3'])){
    $check = mysqli_query($conn, "SELECT id FROM progreso WHERE usuario_id=$id AND ejercicio_id=11");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO progreso(usuario_id, ejercicio_id, completado) VALUES($id, 11, 1)");
        mysqli_query($conn, "UPDATE usuarios SET xp=xp+15, monedas=monedas+8 WHERE id=$id");
        $res = mysqli_query($conn, "SELECT * FROM usuarios WHERE id=$id");
        $_SESSION['usuario'] = mysqli_fetch_assoc($res);
        $logro3 = verificarLogros($conn, $id);
        $mensaje3 = 'ok';
    } else { $mensaje3 = 'ya'; }
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="main-content">

    <div class="ejercicio-header">
        <div>
            <h1>🔀 Condicionales en Python</h1>
            <p>Principiante · Aprende a tomar decisiones con if/else</p>
        </div>
        <div class="xp-badge">⚡ +10 XP por ejercicio</div>
    </div>

    <div style="background:white;border-radius:20px;padding:20px;margin-bottom:25px;box-shadow:0 5px 20px rgba(0,0,0,0.06);">
        <h3 style="font-weight:800;margin-bottom:5px;">📌 Ejercicio 1 — if / else</h3>
        <p style="color:#888;font-size:13px;margin-bottom:15px;">Toma decisiones simples con dos caminos posibles</p>
        <div class="row g-3">
            <div class="col-md-5">
                <div class="teoria-card">
                    <h4>¿Qué son los condicionales?</h4>
                    <p>Los condicionales permiten que tu programa tome decisiones según una condición.</p>
                    <div class="code-example">
edad = 18<br><br>if edad >= 18:<br>&nbsp;&nbsp;&nbsp;&nbsp;print("Eres mayor")<br>else:<br>&nbsp;&nbsp;&nbsp;&nbsp;print("Eres menor")
                    </div>
                    <div style="background:#f8f5ff;border-radius:12px;padding:12px;margin-top:10px;font-size:13px;">
                        💡 Usa <code>if</code> para la condición y <code>else</code> para el caso contrario.
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="terminal">
                    <div class="terminal-header">
                        <div class="dot rojo"></div><div class="dot amarillo"></div><div class="dot verde-dot"></div>
                        <span class="terminal-title">Terminal Interactiva</span>
                    </div>
                    <textarea id="code1" rows="6">edad = 18

if edad >= 18:
    print("Eres mayor de edad")
else:
    print("Eres menor de edad")</textarea>
                </div>
                <div style="display:flex;gap:10px;margin-top:12px;">
                    <button class="btn-game" onclick="validarCond1()">▶ Ejecutar</button>
                    <form method="POST" style="display:inline">
                        <button name="completar1" class="btn-game" style="background:linear-gradient(90deg,#43e97b,#38f9d7)">✅ Marcar completado</button>
                    </form>
                </div>
                <?php if($mensaje == 'ok'): ?>
                    <div class="resultado-ok mt-3">🎉 ¡Completado! Ganaste +10 XP y +5 monedas</div>
                    <?php if($logro1): ?><div class="resultado-ok mt-2">🏆 ¡Nuevo logro desbloqueado! Ganaste XP y monedas extra</div><?php endif; ?>
                <?php elseif($mensaje == 'ya'): ?>
                    <div class="resultado-ok mt-3">✅ Ya habías completado este ejercicio.</div>
                <?php endif; ?>
                <div id="resultado1" class="mt-3"></div>
            </div>
        </div>
    </div>

    <div style="background:white;border-radius:20px;padding:20px;margin-bottom:25px;box-shadow:0 5px 20px rgba(0,0,0,0.06);">
        <h3 style="font-weight:800;margin-bottom:5px;">📌 Ejercicio 2 — elif (múltiples condiciones)</h3>
        <p style="color:#888;font-size:13px;margin-bottom:15px;">Evalúa más de dos posibilidades</p>
        <div class="row g-3">
            <div class="col-md-5">
                <div class="teoria-card">
                    <h4>¿Qué es elif?</h4>
                    <p><code>elif</code> significa "si no, entonces si...". Te permite evaluar varias condiciones en orden.</p>
                    <div class="code-example">
nota = 85<br><br>if nota >= 90:<br>&nbsp;&nbsp;&nbsp;&nbsp;print("Excelente")<br>elif nota >= 70:<br>&nbsp;&nbsp;&nbsp;&nbsp;print("Bien")<br>else:<br>&nbsp;&nbsp;&nbsp;&nbsp;print("Debes mejorar")
                    </div>
                    <div style="background:#f8f5ff;border-radius:12px;padding:12px;margin-top:10px;font-size:13px;">
                        💡 Puedes tener tantos <code>elif</code> como necesites.
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="terminal">
                    <div class="terminal-header">
                        <div class="dot rojo"></div><div class="dot amarillo"></div><div class="dot verde-dot"></div>
                        <span class="terminal-title">Terminal Interactiva</span>
                    </div>
                    <textarea id="code2" rows="7">nota = 85

if nota >= 90:
    print("Excelente")
elif nota >= 70:
    print("Bien")
else:
    print("Debes mejorar")</textarea>
                </div>
                <div style="display:flex;gap:10px;margin-top:12px;">
                    <button class="btn-game" onclick="validarCond2()">▶ Ejecutar</button>
                    <form method="POST" style="display:inline">
                        <button name="completar2" class="btn-game" style="background:linear-gradient(90deg,#43e97b,#38f9d7)">✅ Marcar completado</button>
                    </form>
                </div>
                <?php if($mensaje2 == 'ok'): ?>
                    <div class="resultado-ok mt-3">🎉 ¡Completado! Ganaste +10 XP y +5 monedas</div>
                    <?php if($logro2): ?><div class="resultado-ok mt-2">🏆 ¡Nuevo logro desbloqueado! Ganaste XP y monedas extra</div><?php endif; ?>
                <?php elseif($mensaje2 == 'ya'): ?>
                    <div class="resultado-ok mt-3">✅ Ya habías completado este ejercicio.</div>
                <?php endif; ?>
                <div id="resultado2" class="mt-3"></div>
            </div>
        </div>
    </div>

    <div style="background:white;border-radius:20px;padding:20px;margin-bottom:25px;box-shadow:0 5px 20px rgba(0,0,0,0.06);">
        <h3 style="font-weight:800;margin-bottom:5px;">📌 Ejercicio 3 — Condiciones con and / or ⭐</h3>
        <p style="color:#888;font-size:13px;margin-bottom:15px;">Combina varias condiciones en una sola</p>
        <div class="row g-3">
            <div class="col-md-5">
                <div class="teoria-card">
                    <h4>and y or</h4>
                    <p>Puedes combinar condiciones usando <code>and</code> (las dos deben cumplirse) u <code>or</code> (basta con una).</p>
                    <div class="code-example">
edad = 20<br>tiene_id = True<br><br>if edad >= 18 and tiene_id:<br>&nbsp;&nbsp;&nbsp;&nbsp;print("Puede entrar")<br>else:<br>&nbsp;&nbsp;&nbsp;&nbsp;print("No puede entrar")
                    </div>
                    <div style="background:#f8f5ff;border-radius:12px;padding:12px;margin-top:10px;font-size:13px;">
                        💡 <code>and</code> → ambas verdaderas · <code>or</code> → al menos una verdadera.
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="terminal">
                    <div class="terminal-header">
                        <div class="dot rojo"></div><div class="dot amarillo"></div><div class="dot verde-dot"></div>
                        <span class="terminal-title">Terminal Interactiva</span>
                    </div>
                    <textarea id="code3" rows="7">edad = 20
tiene_id = True

if edad >= 18 and tiene_id:
    print("Puede entrar")
else:
    print("No puede entrar")</textarea>
                </div>
                <div style="display:flex;gap:10px;margin-top:12px;">
                    <button class="btn-game" onclick="validarCond3()">▶ Ejecutar</button>
                    <form method="POST" style="display:inline">
                        <button name="completar3" class="btn-game" style="background:linear-gradient(90deg,#43e97b,#38f9d7)">✅ Marcar completado</button>
                    </form>
                </div>
                <?php if($mensaje3 == 'ok'): ?>
                    <div class="resultado-ok mt-3">🎉 ¡Completado! Ganaste +15 XP y +8 monedas</div>
                    <?php if($logro3): ?><div class="resultado-ok mt-2">🏆 ¡Nuevo logro desbloqueado! Ganaste XP y monedas extra</div><?php endif; ?>
                <?php elseif($mensaje3 == 'ya'): ?>
                    <div class="resultado-ok mt-3">✅ Ya habías completado este ejercicio.</div>
                <?php endif; ?>
                <div id="resultado3" class="mt-3"></div>
            </div>
        </div>
    </div>

    <div style="margin-top:10px;display:flex;gap:10px;">
        <a href="/pycods_v2/ejercicios/variables.php" class="btn-game outline">← Variables</a>
        <a href="/pycods_v2/ejercicios/bucles.php" class="btn-game">Siguiente: Bucles →</a>
    </div>
</div>

<script>
function validarCond1(){
    const code = document.getElementById('code1').value;
    const res = document.getElementById('resultado1');
    if(code.includes('if') && code.includes('print')){
        res.innerHTML = '<div class="resultado-ok">✅ ¡Correcto! Salida simulada: <strong>Eres mayor de edad</strong></div>';
    } else {
        res.innerHTML = '<div class="resultado-error">❌ Debes usar <strong>if</strong> y <strong>print()</strong>.</div>';
    }
}
function validarCond2(){
    const code = document.getElementById('code2').value;
    const res = document.getElementById('resultado2');
    if(code.includes('elif') && code.includes('print')){
        res.innerHTML = '<div class="resultado-ok">✅ ¡Muy bien! Salida simulada: <strong>Bien</strong></div>';
    } else {
        res.innerHTML = '<div class="resultado-error">❌ Debes usar <strong>elif</strong> y <strong>print()</strong>.</div>';
    }
}
function validarCond3(){
    const code = document.getElementById('code3').value;
    const res = document.getElementById('resultado3');
    if((code.includes('and') || code.includes('or')) && code.includes('if') && code.includes('print')){
        res.innerHTML = '<div class="resultado-ok">✅ ¡Excelente! Salida simulada: <strong>Puede entrar</strong></div>';
    } else {
        res.innerHTML = '<div class="resultado-error">❌ Debes usar <strong>and</strong> o <strong>or</strong> dentro de un <strong>if</strong>.</div>';
    }
}
</script>

<?php include '../includes/footer.php'; ?>