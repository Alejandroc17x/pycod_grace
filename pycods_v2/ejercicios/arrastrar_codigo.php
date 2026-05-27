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
    $check = mysqli_query($conn, "SELECT id FROM progreso WHERE usuario_id=$id AND ejercicio_id=5");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO progreso(usuario_id, ejercicio_id, completado) VALUES($id, 5, 1)");
        mysqli_query($conn, "UPDATE usuarios SET xp=xp+20, monedas=monedas+10 WHERE id=$id");
        $res = mysqli_query($conn, "SELECT * FROM usuarios WHERE id=$id");
        $_SESSION['usuario'] = mysqli_fetch_assoc($res);
        $logro1 = verificarLogros($conn, $id);
        $mensaje = 'ok';
    } else { $mensaje = 'ya'; }
}

if(isset($_POST['completar2'])){
    $check = mysqli_query($conn, "SELECT id FROM progreso WHERE usuario_id=$id AND ejercicio_id=12");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO progreso(usuario_id, ejercicio_id, completado) VALUES($id, 12, 1)");
        mysqli_query($conn, "UPDATE usuarios SET xp=xp+20, monedas=monedas+10 WHERE id=$id");
        $res = mysqli_query($conn, "SELECT * FROM usuarios WHERE id=$id");
        $_SESSION['usuario'] = mysqli_fetch_assoc($res);
        $logro2 = verificarLogros($conn, $id);
        $mensaje2 = 'ok';
    } else { $mensaje2 = 'ya'; }
}

if(isset($_POST['completar3'])){
    $check = mysqli_query($conn, "SELECT id FROM progreso WHERE usuario_id=$id AND ejercicio_id=13");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO progreso(usuario_id, ejercicio_id, completado) VALUES($id, 13, 1)");
        mysqli_query($conn, "UPDATE usuarios SET xp=xp+25, monedas=monedas+12 WHERE id=$id");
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
            <h1>🧩 Ordena el Código</h1>
            <p>Arrastra las líneas en el orden correcto para que el programa funcione</p>
        </div>
        <div class="xp-badge">⚡ +20 XP por reto</div>
    </div>

    <style>
    .codigo-container { display:flex; flex-direction:column; gap:10px; margin-top:15px; }
    .linea {
        background:#1e293b; color:white; padding:15px 20px;
        border-radius:12px; cursor:grab; font-family:monospace;
        font-size:15px; transition:0.2s; user-select:none;
        border:2px solid transparent;
    }
    .linea:hover { transform:scale(1.01); border-color:#7b5cff; }
    .linea.drag-over { border-color:#43e97b; background:#1a3a2a; }
    .reto-box { background:white; border-radius:20px; padding:25px; margin-bottom:25px; box-shadow:0 5px 20px rgba(0,0,0,0.06); }
    </style>

    <div class="reto-box">
        <h3 style="font-weight:800;margin-bottom:5px;">🧩 Reto 1 — Ordena las variables</h3>
        <p style="color:#888;font-size:13px;">Primero debes declarar la variable, luego mostrarla</p>
        <div class="codigo-container" id="codigo1">
            <div class="linea" draggable="true">print(nombre)</div>
            <div class="linea" draggable="true">nombre = "Samuel"</div>
        </div>
        <div style="display:flex;gap:10px;margin-top:15px;flex-wrap:wrap;">
            <button class="btn-game" onclick="verificarOrden('codigo1', ['nombre = &quot;Samuel&quot;', 'print(nombre)'], 'resultado1')">✅ Verificar</button>
            <form method="POST" style="display:inline">
                <button name="completar1" class="btn-game" style="background:linear-gradient(90deg,#43e97b,#38f9d7)">🎉 Reclamar XP</button>
            </form>
        </div>
        <?php if($mensaje == 'ok'): ?>
            <div class="resultado-ok mt-3">🎉 Ganaste +20 XP y +10 monedas</div>
            <?php if($logro1): ?><div class="resultado-ok mt-2">🏆 ¡Nuevo logro desbloqueado! Ganaste XP y monedas extra</div><?php endif; ?>
        <?php elseif($mensaje == 'ya'): ?>
            <div class="resultado-ok mt-3">✅ Ya habías completado este reto.</div>
        <?php endif; ?>
        <div id="resultado1" class="mt-3"></div>
    </div>

    <div class="reto-box">
        <h3 style="font-weight:800;margin-bottom:5px;">🧩 Reto 2 — Ordena el condicional</h3>
        <p style="color:#888;font-size:13px;">Un if siempre va después de definir la variable que evalúa</p>
        <div class="codigo-container" id="codigo2">
            <div class="linea" draggable="true">&nbsp;&nbsp;&nbsp;&nbsp;print("Mayor de edad")</div>
            <div class="linea" draggable="true">edad = 18</div>
            <div class="linea" draggable="true">if edad >= 18:</div>
        </div>
        <div style="display:flex;gap:10px;margin-top:15px;flex-wrap:wrap;">
            <button class="btn-game" onclick="verificarOrden('codigo2', ['edad = 18', 'if edad >= 18:', '    print(&quot;Mayor de edad&quot;)'], 'resultado2')">✅ Verificar</button>
            <form method="POST" style="display:inline">
                <button name="completar2" class="btn-game" style="background:linear-gradient(90deg,#43e97b,#38f9d7)">🎉 Reclamar XP</button>
            </form>
        </div>
        <?php if($mensaje2 == 'ok'): ?>
            <div class="resultado-ok mt-3">🎉 Ganaste +20 XP y +10 monedas</div>
            <?php if($logro2): ?><div class="resultado-ok mt-2">🏆 ¡Nuevo logro desbloqueado! Ganaste XP y monedas extra</div><?php endif; ?>
        <?php elseif($mensaje2 == 'ya'): ?>
            <div class="resultado-ok mt-3">✅ Ya habías completado este reto.</div>
        <?php endif; ?>
        <div id="resultado2" class="mt-3"></div>
    </div>

    <div class="reto-box">
        <h3 style="font-weight:800;margin-bottom:5px;">🧩 Reto 3 — Ordena el bucle ⭐</h3>
        <p style="color:#888;font-size:13px;">El bucle for necesita definir primero la lista que va a recorrer</p>
        <div class="codigo-container" id="codigo3">
            <div class="linea" draggable="true">&nbsp;&nbsp;&nbsp;&nbsp;print(fruta)</div>
            <div class="linea" draggable="true">for fruta in frutas:</div>
            <div class="linea" draggable="true">frutas = ["manzana", "pera", "uva"]</div>
        </div>
        <div style="display:flex;gap:10px;margin-top:15px;flex-wrap:wrap;">
            <button class="btn-game" onclick="verificarOrden('codigo3', ['frutas = [&quot;manzana&quot;, &quot;pera&quot;, &quot;uva&quot;]', 'for fruta in frutas:', '    print(fruta)'], 'resultado3')">✅ Verificar</button>
            <form method="POST" style="display:inline">
                <button name="completar3" class="btn-game" style="background:linear-gradient(90deg,#43e97b,#38f9d7)">🎉 Reclamar XP</button>
            </form>
        </div>
        <?php if($mensaje3 == 'ok'): ?>
            <div class="resultado-ok mt-3">🎉 Ganaste +25 XP y +12 monedas</div>
            <?php if($logro3): ?><div class="resultado-ok mt-2">🏆 ¡Nuevo logro desbloqueado! Ganaste XP y monedas extra</div><?php endif; ?>
        <?php elseif($mensaje3 == 'ya'): ?>
            <div class="resultado-ok mt-3">✅ Ya habías completado este reto.</div>
        <?php endif; ?>
        <div id="resultado3" class="mt-3"></div>
    </div>

    <div style="margin-top:10px;display:flex;gap:10px;">
        <a href="/pycods_v2/dashboard.php" class="btn-game outline">← Volver al Dashboard</a>
        <a href="/pycods_v2/ejercicios/variables.php" class="btn-game">Ir a Ejercicios →</a>
    </div>
</div>

<script>
function makeDraggable(containerId){
    const container = document.getElementById(containerId);
    let dragged = null;
    container.querySelectorAll('.linea').forEach(item => {
        item.addEventListener('dragstart', () => { dragged = item; item.style.opacity='0.5'; });
        item.addEventListener('dragend', () => { item.style.opacity='1'; });
        item.addEventListener('dragover', e => { e.preventDefault(); item.classList.add('drag-over'); });
        item.addEventListener('dragleave', () => item.classList.remove('drag-over'));
        item.addEventListener('drop', e => {
            e.preventDefault();
            item.classList.remove('drag-over');
            if(dragged !== item){
                const nodes = [...container.children];
                const di = nodes.indexOf(dragged);
                const ii = nodes.indexOf(item);
                if(di < ii) container.insertBefore(dragged, item.nextSibling);
                else container.insertBefore(dragged, item);
            }
        });
    });
}
makeDraggable('codigo1');
makeDraggable('codigo2');
makeDraggable('codigo3');

function verificarOrden(containerId, orden, resultadoId){
    const lineas = document.querySelectorAll('#' + containerId + ' .linea');
    const res = document.getElementById(resultadoId);
    let correcto = true;
    lineas.forEach((l, i) => {
        if(l.innerText.trim() !== orden[i]) correcto = false;
    });
    if(correcto){
        res.innerHTML = '<div class="resultado-ok">🎉 ¡Correcto! El código está bien ordenado. Reclama tu XP.</div>';
    } else {
        res.innerHTML = '<div class="resultado-error">❌ El orden es incorrecto. Sigue intentando.</div>';
    }
}
</script>

<?php include '../includes/footer.php'; ?>