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
    $check = mysqli_query($conn, "SELECT id FROM progreso WHERE usuario_id=$id AND ejercicio_id=3");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO progreso(usuario_id, ejercicio_id, completado) VALUES($id, 3, 1)");
        mysqli_query($conn, "UPDATE usuarios SET xp=xp+15, monedas=monedas+8 WHERE id=$id");
        $res = mysqli_query($conn, "SELECT * FROM usuarios WHERE id=$id");
        $_SESSION['usuario'] = mysqli_fetch_assoc($res);
        $logro1 = verificarLogros($conn, $id);
        $mensaje = 'ok';
    } else { $mensaje = 'ya'; }
}

if(isset($_POST['completar2'])){
    $check = mysqli_query($conn, "SELECT id FROM progreso WHERE usuario_id=$id AND ejercicio_id=6");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO progreso(usuario_id, ejercicio_id, completado) VALUES($id, 6, 1)");
        mysqli_query($conn, "UPDATE usuarios SET xp=xp+15, monedas=monedas+8 WHERE id=$id");
        $res = mysqli_query($conn, "SELECT * FROM usuarios WHERE id=$id");
        $_SESSION['usuario'] = mysqli_fetch_assoc($res);
        $logro2 = verificarLogros($conn, $id);
        $mensaje2 = 'ok';
    } else { $mensaje2 = 'ya'; }
}

if(isset($_POST['completar3'])){
    $check = mysqli_query($conn, "SELECT id FROM progreso WHERE usuario_id=$id AND ejercicio_id=7");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO progreso(usuario_id, ejercicio_id, completado) VALUES($id, 7, 1)");
        mysqli_query($conn, "UPDATE usuarios SET xp=xp+20, monedas=monedas+10 WHERE id=$id");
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
            <h1>🔄 Bucles en Python</h1>
            <p>Intermedio · Aprende a repetir instrucciones</p>
        </div>
        <div class="xp-badge">⚡ +15 XP por ejercicio</div>
    </div>

    <div style="background:white;border-radius:20px;padding:20px;margin-bottom:25px;box-shadow:0 5px 20px rgba(0,0,0,0.06);">
        <h3 style="font-weight:800;margin-bottom:5px;">📌 Ejercicio 1 — Bucle <code>for</code></h3>
        <p style="color:#888;font-size:13px;margin-bottom:15px;">Repite una acción un número determinado de veces</p>
        <div class="row g-3">
            <div class="col-md-5">
                <div class="teoria-card">
                    <h4>¿Qué son los bucles?</h4>
                    <p>Los bucles permiten repetir instrucciones muchas veces sin escribirlas una por una.</p>
                    <div class="code-example">
for i in range(5):<br>&nbsp;&nbsp;&nbsp;&nbsp;print(i)<br><br># Imprime: 0, 1, 2, 3, 4
                    </div>
                    <div style="background:#f8f5ff;border-radius:12px;padding:12px;margin-top:10px;font-size:13px;">
                        💡 <strong>Recuerda:</strong> <code>range(5)</code> genera números del 0 al 4.
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="terminal">
                    <div class="terminal-header">
                        <div class="dot rojo"></div><div class="dot amarillo"></div><div class="dot verde-dot"></div>
                        <span class="terminal-title">Terminal Interactiva</span>
                    </div>
                    <textarea id="code1" rows="6">for i in range(5):
    print(i)</textarea>
                </div>
                <div style="display:flex;gap:10px;margin-top:12px;">
                    <button class="btn-game" onclick="validarFor()">▶ Ejecutar</button>
                    <form method="POST" style="display:inline">
                        <button name="completar1" class="btn-game" style="background:linear-gradient(90deg,#43e97b,#38f9d7)">✅ Marcar completado</button>
                    </form>
                </div>
                <?php if($mensaje == 'ok'): ?>
                    <div class="resultado-ok mt-3">🎉 ¡Completado! Ganaste +15 XP y +8 monedas</div>
                    <?php if($logro1): ?><div class="resultado-ok mt-2">🏆 ¡Nuevo logro desbloqueado! Ganaste XP y monedas extra</div><?php endif; ?>
                <?php elseif($mensaje == 'ya'): ?>
                    <div class="resultado-ok mt-3">✅ Ya habías completado este ejercicio.</div>
                <?php endif; ?>
                <div id="resultado1" class="mt-3"></div>
            </div>
        </div>
    </div>

    <div style="background:white;border-radius:20px;padding:20px;margin-bottom:25px;box-shadow:0 5px 20px rgba(0,0,0,0.06);">
        <h3 style="font-weight:800;margin-bottom:5px;">📌 Ejercicio 2 — Bucle <code>while</code></h3>
        <p style="color:#888;font-size:13px;margin-bottom:15px;">Repite mientras una condición sea verdadera</p>
        <div class="row g-3">
            <div class="col-md-5">
                <div class="teoria-card">
                    <h4>¿Qué es el while?</h4>
                    <p>El bucle <code>while</code> repite un bloque de código mientras una condición sea <strong>True</strong>.</p>
                    <div class="code-example">
contador = 0<br><br>while contador &lt; 3:<br>&nbsp;&nbsp;&nbsp;&nbsp;print(contador)<br>&nbsp;&nbsp;&nbsp;&nbsp;contador = contador + 1<br><br># Imprime: 0, 1, 2
                    </div>
                    <div style="background:#f8f5ff;border-radius:12px;padding:12px;margin-top:10px;font-size:13px;">
                        ⚠️ <strong>Cuidado:</strong> Si la condición nunca es False, el bucle no termina.
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="terminal">
                    <div class="terminal-header">
                        <div class="dot rojo"></div><div class="dot amarillo"></div><div class="dot verde-dot"></div>
                        <span class="terminal-title">Terminal Interactiva</span>
                    </div>
                    <textarea id="code2" rows="6">contador = 0

while contador < 3:
    print(contador)
    contador = contador + 1</textarea>
                </div>
                <div style="display:flex;gap:10px;margin-top:12px;">
                    <button class="btn-game" onclick="validarWhile()">▶ Ejecutar</button>
                    <form method="POST" style="display:inline">
                        <button name="completar2" class="btn-game" style="background:linear-gradient(90deg,#43e97b,#38f9d7)">✅ Marcar completado</button>
                    </form>
                </div>
                <?php if($mensaje2 == 'ok'): ?>
                    <div class="resultado-ok mt-3">🎉 ¡Completado! Ganaste +15 XP y +8 monedas</div>
                    <?php if($logro2): ?><div class="resultado-ok mt-2">🏆 ¡Nuevo logro desbloqueado! Ganaste XP y monedas extra</div><?php endif; ?>
                <?php elseif($mensaje2 == 'ya'): ?>
                    <div class="resultado-ok mt-3">✅ Ya habías completado este ejercicio.</div>
                <?php endif; ?>
                <div id="resultado2" class="mt-3"></div>
            </div>
        </div>
    </div>

    <div style="background:white;border-radius:20px;padding:20px;margin-bottom:25px;box-shadow:0 5px 20px rgba(0,0,0,0.06);">
        <h3 style="font-weight:800;margin-bottom:5px;">📌 Ejercicio 3 — Bucle <code>for</code> con lista ⭐</h3>
        <p style="color:#888;font-size:13px;margin-bottom:15px;">Recorre todos los elementos de una lista</p>
        <div class="row g-3">
            <div class="col-md-5">
                <div class="teoria-card">
                    <h4>For con listas</h4>
                    <p>Puedes usar <code>for</code> para recorrer cada elemento de una lista automáticamente.</p>
                    <div class="code-example">
frutas = ["manzana", "pera", "uva"]<br><br>for fruta in frutas:<br>&nbsp;&nbsp;&nbsp;&nbsp;print(fruta)<br><br># Imprime cada fruta
                    </div>
                    <div style="background:#f8f5ff;border-radius:12px;padding:12px;margin-top:10px;font-size:13px;">
                        💡 <strong>Pro tip:</strong> El <code>for</code> funciona con cualquier lista, no solo números.
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="terminal">
                    <div class="terminal-header">
                        <div class="dot rojo"></div><div class="dot amarillo"></div><div class="dot verde-dot"></div>
                        <span class="terminal-title">Terminal Interactiva</span>
                    </div>
                    <textarea id="code3" rows="6">frutas = ["manzana", "pera", "uva"]

for fruta in frutas:
    print(fruta)</textarea>
                </div>
                <div style="display:flex;gap:10px;margin-top:12px;">
                    <button class="btn-game" onclick="validarLista()">▶ Ejecutar</button>
                    <form method="POST" style="display:inline">
                        <button name="completar3" class="btn-game" style="background:linear-gradient(90deg,#43e97b,#38f9d7)">✅ Marcar completado</button>
                    </form>
                </div>
                <?php if($mensaje3 == 'ok'): ?>
                    <div class="resultado-ok mt-3">🎉 ¡Completado! Ganaste +20 XP y +10 monedas</div>
                    <?php if($logro3): ?><div class="resultado-ok mt-2">🏆 ¡Nuevo logro desbloqueado! Ganaste XP y monedas extra</div><?php endif; ?>
                <?php elseif($mensaje3 == 'ya'): ?>
                    <div class="resultado-ok mt-3">✅ Ya habías completado este ejercicio.</div>
                <?php endif; ?>
                <div id="resultado3" class="mt-3"></div>
            </div>
        </div>
    </div>

    <div style="margin-top:10px;display:flex;gap:10px;">
        <a href="/pycods_v2/ejercicios/condicionales.php" class="btn-game outline">← Condicionales</a>
        <a href="/pycods_v2/juegos/memoria.php" class="btn-game">¡Jugar Memoria! 🎮 →</a>
    </div>
</div>

<script>
function validarFor(){
    const code = document.getElementById('code1').value;
    const res = document.getElementById('resultado1');
    if(code.includes('for') && code.includes('print')){
        res.innerHTML = '<div class="resultado-ok">✅ ¡Muy bien! Salida simulada:<br><code style="color:#333">0<br>1<br>2<br>3<br>4</code></div>';
    } else {
        res.innerHTML = '<div class="resultado-error">❌ Debes usar <strong>for</strong> y <strong>print()</strong>.</div>';
    }
}
function validarWhile(){
    const code = document.getElementById('code2').value;
    const res = document.getElementById('resultado2');
    if(code.includes('while') && code.includes('print')){
        res.innerHTML = '<div class="resultado-ok">✅ ¡Excelente! Salida simulada:<br><code style="color:#333">0<br>1<br>2</code></div>';
    } else {
        res.innerHTML = '<div class="resultado-error">❌ Debes usar <strong>while</strong> y <strong>print()</strong>.</div>';
    }
}
function validarLista(){
    const code = document.getElementById('code3').value;
    const res = document.getElementById('resultado3');
    if(code.includes('for') && code.includes('print') && (code.includes('[') || code.includes('frutas'))){
        res.innerHTML = '<div class="resultado-ok">✅ ¡Perfecto! Salida simulada:<br><code style="color:#333">manzana<br>pera<br>uva</code></div>';
    } else {
        res.innerHTML = '<div class="resultado-error">❌ Debes usar <strong>for</strong>, una lista <strong>[]</strong> y <strong>print()</strong>.</div>';
    }
}
</script>

<?php include '../includes/footer.php'; ?>