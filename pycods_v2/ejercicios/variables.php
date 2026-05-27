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

// Ejercicio 1 - Variables básicas (id=1)
if(isset($_POST['completar1'])){
    $check = mysqli_query($conn, "SELECT id FROM progreso WHERE usuario_id=$id AND ejercicio_id=1");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO progreso(usuario_id, ejercicio_id, completado) VALUES($id, 1, 1)");
        mysqli_query($conn, "UPDATE usuarios SET xp=xp+10, monedas=monedas+5 WHERE id=$id");
        $res = mysqli_query($conn, "SELECT * FROM usuarios WHERE id=$id");
        $_SESSION['usuario'] = mysqli_fetch_assoc($res);
        $logro1 = verificarLogros($conn, $id);
        $mensaje = 'ok';
    } else { $mensaje = 'ya'; }
}

// Ejercicio 2 - Tipos de datos (id=8)
if(isset($_POST['completar2'])){
    $check = mysqli_query($conn, "SELECT id FROM progreso WHERE usuario_id=$id AND ejercicio_id=8");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO progreso(usuario_id, ejercicio_id, completado) VALUES($id, 8, 1)");
        mysqli_query($conn, "UPDATE usuarios SET xp=xp+10, monedas=monedas+5 WHERE id=$id");
        $res = mysqli_query($conn, "SELECT * FROM usuarios WHERE id=$id");
        $_SESSION['usuario'] = mysqli_fetch_assoc($res);
        $logro2 = verificarLogros($conn, $id);
        $mensaje2 = 'ok';
    } else { $mensaje2 = 'ya'; }
}

// Ejercicio 3 - Operaciones con variables (id=9)
if(isset($_POST['completar3'])){
    $check = mysqli_query($conn, "SELECT id FROM progreso WHERE usuario_id=$id AND ejercicio_id=9");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO progreso(usuario_id, ejercicio_id, completado) VALUES($id, 9, 1)");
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
            <h1>📦 Variables en Python</h1>
            <p>Principiante · Aprende a almacenar información</p>
        </div>
        <div class="xp-badge">⚡ +10 XP por ejercicio</div>
    </div>

    <!-- ===== EJERCICIO 1: VARIABLES BÁSICAS ===== -->
    <div style="background:white;border-radius:20px;padding:20px;margin-bottom:25px;box-shadow:0 5px 20px rgba(0,0,0,0.06);">
        <h3 style="font-weight:800;margin-bottom:5px;">📌 Ejercicio 1 — Variables básicas</h3>
        <p style="color:#888;font-size:13px;margin-bottom:15px;">Aprende a guardar información en una variable</p>
        <div class="row g-3">
            <div class="col-md-5">
                <div class="teoria-card">
                    <h4>¿Qué son las variables?</h4>
                    <p>Las variables son contenedores que almacenan información para que podamos usarla y manipularla en nuestro programa.</p>
                    <div class="code-example">
nombre = "PyCods"<br>edad = 10<br>activo = True
                    </div>
                    <div style="background:#f8f5ff;border-radius:12px;padding:12px;margin-top:10px;font-size:13px;">
                        💡 <strong>Recuerda:</strong> Puedes guardar texto, números, booleanos, etc.
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="terminal">
                    <div class="terminal-header">
                        <div class="dot rojo"></div><div class="dot amarillo"></div><div class="dot verde-dot"></div>
                        <span class="terminal-title">Terminal Interactiva</span>
                    </div>
                    <textarea id="code1" rows="6">nombre = "Samuel"

print(nombre)</textarea>
                </div>
                <div style="display:flex;gap:10px;margin-top:12px;">
                    <button class="btn-game" onclick="validarVar1()">▶ Ejecutar</button>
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

    <!-- ===== EJERCICIO 2: TIPOS DE DATOS ===== -->
    <div style="background:white;border-radius:20px;padding:20px;margin-bottom:25px;box-shadow:0 5px 20px rgba(0,0,0,0.06);">
        <h3 style="font-weight:800;margin-bottom:5px;">📌 Ejercicio 2 — Tipos de datos</h3>
        <p style="color:#888;font-size:13px;margin-bottom:15px;">Conoce los diferentes tipos de datos que puedes guardar</p>
        <div class="row g-3">
            <div class="col-md-5">
                <div class="teoria-card">
                    <h4>Tipos de datos en Python</h4>
                    <p>Cada variable puede guardar un tipo diferente de dato según lo que necesites.</p>
                    <div class="code-example">
texto = "Hola"        # str<br>numero = 42           # int<br>decimal = 3.14        # float<br>verdadero = True      # bool
                    </div>
                    <div style="background:#f8f5ff;border-radius:12px;padding:12px;margin-top:10px;font-size:13px;">
                        💡 Usa <code>type(variable)</code> para saber qué tipo es.
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="terminal">
                    <div class="terminal-header">
                        <div class="dot rojo"></div><div class="dot amarillo"></div><div class="dot verde-dot"></div>
                        <span class="terminal-title">Terminal Interactiva</span>
                    </div>
                    <textarea id="code2" rows="6">nombre = "Samuel"
edad = 15
altura = 1.70
activo = True

print(type(nombre))
print(type(edad))</textarea>
                </div>
                <div style="display:flex;gap:10px;margin-top:12px;">
                    <button class="btn-game" onclick="validarVar2()">▶ Ejecutar</button>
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

    <!-- ===== EJERCICIO 3: OPERACIONES ===== -->
    <div style="background:white;border-radius:20px;padding:20px;margin-bottom:25px;box-shadow:0 5px 20px rgba(0,0,0,0.06);">
        <h3 style="font-weight:800;margin-bottom:5px;">📌 Ejercicio 3 — Operaciones con variables ⭐</h3>
        <p style="color:#888;font-size:13px;margin-bottom:15px;">Suma, resta y combina variables entre sí</p>
        <div class="row g-3">
            <div class="col-md-5">
                <div class="teoria-card">
                    <h4>Operar con variables</h4>
                    <p>Puedes hacer operaciones matemáticas y combinar texto usando variables.</p>
                    <div class="code-example">
a = 10<br>b = 5<br>suma = a + b<br>print(suma)  # 15<br><br>nombre = "Samuel"<br>print("Hola " + nombre)
                    </div>
                    <div style="background:#f8f5ff;border-radius:12px;padding:12px;margin-top:10px;font-size:13px;">
                        💡 <strong>Pro tip:</strong> Puedes combinar texto con <code>+</code> o con <code>f"..."</code>.
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="terminal">
                    <div class="terminal-header">
                        <div class="dot rojo"></div><div class="dot amarillo"></div><div class="dot verde-dot"></div>
                        <span class="terminal-title">Terminal Interactiva</span>
                    </div>
                    <textarea id="code3" rows="6">a = 10
b = 5
suma = a + b
print(suma)

nombre = "Samuel"
print("Hola " + nombre)</textarea>
                </div>
                <div style="display:flex;gap:10px;margin-top:12px;">
                    <button class="btn-game" onclick="validarVar3()">▶ Ejecutar</button>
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
        <a href="/pycods_v2/dashboard.php" class="btn-game outline">← Volver</a>
        <a href="/pycods_v2/ejercicios/condicionales.php" class="btn-game">Siguiente: Condicionales →</a>
    </div>
</div>

<script>
function validarVar1(){
    const code = document.getElementById('code1').value;
    const res = document.getElementById('resultado1');
    if(code.includes('print') && code.includes('nombre')){
        res.innerHTML = '<div class="resultado-ok">✅ ¡Muy bien! Salida simulada: <strong>Samuel</strong></div>';
    } else if(code.includes('print')){
        res.innerHTML = '<div class="resultado-ok">✅ Usaste print(). Guarda un valor en una variable primero.</div>';
    } else {
        res.innerHTML = '<div class="resultado-error">❌ Debes usar <strong>print()</strong> para mostrar el resultado.</div>';
    }
}
function validarVar2(){
    const code = document.getElementById('code2').value;
    const res = document.getElementById('resultado2');
    if(code.includes('print') && code.includes('type')){
        res.innerHTML = '<div class="resultado-ok">✅ ¡Perfecto! Salida simulada:<br><code style="color:#333">&lt;class \'str\'&gt;<br>&lt;class \'int\'&gt;</code></div>';
    } else if(code.includes('print')){
        res.innerHTML = '<div class="resultado-ok">✅ Bien. Intenta usar <strong>type()</strong> para ver el tipo de dato.</div>';
    } else {
        res.innerHTML = '<div class="resultado-error">❌ Debes usar <strong>print()</strong> y <strong>type()</strong>.</div>';
    }
}
function validarVar3(){
    const code = document.getElementById('code3').value;
    const res = document.getElementById('resultado3');
    if(code.includes('print') && (code.includes('+') || code.includes('suma'))){
        res.innerHTML = '<div class="resultado-ok">✅ ¡Excelente! Salida simulada:<br><code style="color:#333">15<br>Hola Samuel</code></div>';
    } else {
        res.innerHTML = '<div class="resultado-error">❌ Debes hacer una operación con variables y usar <strong>print()</strong>.</div>';
    }
}
</script>

<?php include '../includes/footer.php'; ?>