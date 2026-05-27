<?php
include '../includes/auth.php';
include '../config/db.php';

$usuario = $_SESSION['usuario'];
$id = $usuario['id'];

// Dar XP al ganar (llamada AJAX)
if(isset($_POST['ganar'])){
    mysqli_query($conn, "UPDATE usuarios SET xp=xp+20, monedas=monedas+10 WHERE id=$id");
    $res = mysqli_query($conn, "SELECT * FROM usuarios WHERE id=$id");
    $_SESSION['usuario'] = mysqli_fetch_assoc($res);
    echo json_encode(['ok'=>true]);
    exit;
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="main-content">

    <div class="ejercicio-header">
        <div>
            <h1>🧠 Juego de Memoria</h1>
            <p>Encuentra las parejas de conceptos Python</p>
        </div>
        <div style="display:flex;gap:10px;align-items:center;">
            <div class="xp-badge">⚡ +20 XP</div>
            <div class="xp-badge" style="background:rgba(255,255,255,0.2)">🎯 <span id="movimientos">0</span> movimientos</div>
        </div>
    </div>

    <div class="memory-board" id="tablero"></div>

    <div id="resultado" class="mt-4" style="display:none">
        <div class="resultado-ok" style="text-align:center;font-size:18px;padding:25px;">
            🎉 ¡Increíble! Completaste el juego de memoria<br>
            <strong>⚡ +20 XP y 🪙 +10 monedas agregados a tu cuenta</strong>
        </div>
    </div>

    <div style="margin-top:20px">
        <button class="btn-game outline" onclick="reiniciar()">🔄 Reiniciar juego</button>
        <a href="/pycods_v2/dashboard.php" class="btn-game" style="margin-left:10px">← Volver</a>
    </div>
</div>

<script>
const pares = [
    { concepto: 'print()', definicion: 'Mostrar texto' },
    { concepto: 'if', definicion: 'Decisión' },
    { concepto: 'for', definicion: 'Repetir' },
    { concepto: 'variable', definicion: 'Guardar datos' },
    { concepto: 'def', definicion: 'Función' },
    { concepto: 'list', definicion: 'Lista de datos' },
];

let cartas = [], primera = null, segunda = null, bloqueado = false, pairesEncontrados = 0, movs = 0;

function mezclar(arr){ return arr.sort(() => Math.random() - 0.5); }

function crearTablero(){
    const tablero = document.getElementById('tablero');
    tablero.innerHTML = '';
    cartas = [];
    primera = null; segunda = null; pairesEncontrados = 0; movs = 0;
    document.getElementById('movimientos').textContent = 0;
    document.getElementById('resultado').style.display = 'none';

    let todas = [];
    pares.forEach((p, i) => {
        todas.push({ id: i, texto: p.concepto, tipo: 'concepto' });
        todas.push({ id: i, texto: p.definicion, tipo: 'definicion' });
    });
    mezclar(todas);

    todas.forEach((item, idx) => {
        const card = document.createElement('div');
        card.className = 'memory-card';
        card.dataset.id = item.id;
        card.innerHTML = `
            <div class="card-inner">
                <div class="card-front">❓</div>
                <div class="card-back">${item.texto}</div>
            </div>`;
        card.addEventListener('click', () => voltear(card));
        tablero.appendChild(card);
        cartas.push(card);
    });
}

function voltear(card){
    if(bloqueado || card.classList.contains('flip') || card.classList.contains('matched')) return;
    card.classList.add('flip');

    if(!primera){ primera = card; return; }
    segunda = card;
    movs++;
    document.getElementById('movimientos').textContent = movs;
    bloqueado = true;

    if(primera.dataset.id === segunda.dataset.id){
        primera.classList.add('matched');
        segunda.classList.add('matched');
        pairesEncontrados++;
        primera = null; segunda = null; bloqueado = false;

        if(pairesEncontrados === pares.length){
            document.getElementById('resultado').style.display = 'block';
            fetch('', { method: 'POST', headers: {'Content-Type':'application/x-www-form-urlencoded'}, body: 'ganar=1' });
        }
    } else {
        setTimeout(() => {
            primera.classList.remove('flip');
            segunda.classList.remove('flip');
            primera = null; segunda = null; bloqueado = false;
        }, 1000);
    }
}

function reiniciar(){ crearTablero(); }

crearTablero();
</script>

<?php include '../includes/footer.php'; ?>
