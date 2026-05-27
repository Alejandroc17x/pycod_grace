<?php
include '../includes/auth.php';
include '../config/db.php';

$usuario=$_SESSION['usuario'];
$id=$usuario['id'];
$mensaje='';

if(isset($_POST['guardar'])){

    $ojos=$_POST['ojos'];
    $boca=$_POST['boca'];
    $color=$_POST['color'];
    $accesorio=$_POST['accesorio'];

    $check=mysqli_query($conn,"SELECT id FROM monstruos WHERE usuario_id=$id");

    if(mysqli_num_rows($check)>0){

        mysqli_query($conn,"
            UPDATE monstruos
            SET ojos='$ojos',
                boca='$boca',
                color='$color',
                accesorio='$accesorio'
            WHERE usuario_id=$id
        ");

    }else{

        mysqli_query($conn,"
            INSERT INTO monstruos(usuario_id,ojos,boca,color,accesorio)
            VALUES($id,'$ojos','$boca','$color','$accesorio')
        ");

        mysqli_query($conn,"
            UPDATE usuarios
            SET monedas=monedas+10
            WHERE id=$id
        ");
    }

    $mensaje='ok';
}

$res=mysqli_query($conn,"SELECT * FROM monstruos WHERE usuario_id=$id");
$monstruo=mysqli_num_rows($res)>0?mysqli_fetch_assoc($res):null;

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<style>

.monster-preview{
    padding:40px;
    border-radius:20px;
    background:#eef;
}

.monster{
    width:250px;
    height:250px;
    border-radius:50%;
    margin:auto;
    position:relative;
    border:6px solid #000;
    background:#43e97b;
}

.eye{
    width:30px;
    height:30px;
    background:#000;
    border-radius:50%;
    position:absolute;
    top:70px;
}

.left{left:65px;}
.right{right:65px;}

.mouth{
    width:100px;
    height:50px;
    border:6px solid #000;
    border-top:none;
    border-radius:0 0 100px 100px;
    position:absolute;
    bottom:55px;
    left:50%;
    transform:translateX(-50%);
}

.teeth{
    background:white;
}

.tongue{
    background:red;
    border-radius:0 0 40px 40px;
}

.evil-eye{
    transform:rotate(25deg);
}

.hat{
    width:120px;
    height:45px;
    background:black;
    position:absolute;
    top:-35px;
    left:50%;
    transform:translateX(-50%);
}

.hat::after{
    content:'';
    width:160px;
    height:15px;
    background:black;
    position:absolute;
    bottom:-8px;
    left:-20px;
}

.crown{
    position:absolute;
    top:-45px;
    left:50%;
    transform:translateX(-50%);
    width:80px;
    height:50px;
    background:gold;
    clip-path:polygon(
        0 100%,
        20% 20%,
        40% 100%,
        60% 20%,
        80% 100%,
        100% 20%,
        100% 100%
    );
}

.glasses{
    position:absolute;
    top:60px;
    left:50%;
    transform:translateX(-50%);
    width:140px;
    height:35px;
    border:6px solid #000;
    border-radius:10px;
}

.hidden{
    display:none;
}

.opt-btn.selected{
    background:#7b5cff;
    color:white;
}

</style>

<div class="main-content">

<h2>👾 Mi Monstruo</h2>

<?php if($mensaje=='ok'): ?>
<div class="resultado-ok">
Guardado correctamente
</div>
<?php endif; ?>

<div class="row">

<div class="col-md-5">

<div class="monster-preview">

<div id="monster" class="monster">

<div id="hat" class="hat hidden"></div>
<div id="crown" class="crown hidden"></div>

<div class="eye left"></div>
<div class="eye right"></div>

<div id="glasses" class="glasses hidden"></div>

<div id="mouth" class="mouth"></div>

</div>

</div>

<br>

<form method="POST">

<h4>👀 Ojos</h4>

<button type="button" class="opt-btn" onclick="setOpt('ojos','ojos1',this)">Normal</button>
<button type="button" class="opt-btn" onclick="setOpt('ojos','ojos2',this)">Gafas</button>
<button type="button" class="opt-btn" onclick="setOpt('ojos','ojos3',this)">Grandes</button>
<button type="button" class="opt-btn" onclick="setOpt('ojos','ojos4',this)">Malvado</button>

<input type="hidden" name="ojos" id="ojos"
value="<?= $monstruo['ojos']??'ojos1' ?>">

<br><br>

<h4>👄 Boca</h4>

<button type="button" class="opt-btn" onclick="setOpt('boca','boca1',this)">Sonrisa</button>
<button type="button" class="opt-btn" onclick="setOpt('boca','boca2',this)">Dientes</button>
<button type="button" class="opt-btn" onclick="setOpt('boca','boca3',this)">Lengua</button>

<input type="hidden" name="boca" id="boca"
value="<?= $monstruo['boca']??'boca1' ?>">

<br><br>

<h4>🎨 Color</h4>

<button type="button" onclick="setColor('#43e97b')">Verde</button>
<button type="button" onclick="setColor('#7b5cff')">Morado</button>
<button type="button" onclick="setColor('#5b9fff')">Azul</button>
<button type="button" onclick="setColor('#ff9933')">Naranja</button>

<input type="hidden" name="color" id="color"
value="<?= $monstruo['color']??'verde' ?>">

<br><br>

<h4>🎩 Accesorio</h4>

<button type="button" onclick="setOpt('accesorio','ninguno',this)">Nada</button>
<button type="button" onclick="setOpt('accesorio','gorro',this)">Gorro</button>
<button type="button" onclick="setOpt('accesorio','lentes',this)">Lentes</button>
<button type="button" onclick="setOpt('accesorio','corona',this)">Corona</button>

<input type="hidden" name="accesorio" id="accesorio"
value="<?= $monstruo['accesorio']??'ninguno' ?>">

<br><br>

<button name="guardar" class="btn-game">
Guardar monstruo
</button>

</form>

</div>

</div>

</div>

<script>

let seleccion={
ojos:'<?= $monstruo['ojos']??'ojos1' ?>',
boca:'<?= $monstruo['boca']??'boca1' ?>',
accesorio:'<?= $monstruo['accesorio']??'ninguno' ?>'
};

function setOpt(campo,valor){

document.getElementById(campo).value=valor;
seleccion[campo]=valor;
actualizarMonstruo();

}

function setColor(color){

document.getElementById('monster').style.background=color;
document.getElementById('color').value=color;

}

function actualizarMonstruo(){

const ojos=document.querySelectorAll('.eye');
const boca=document.getElementById('mouth');

ojos.forEach(o=>o.className=o.classList.contains('left')
?'eye left'
:'eye right');

boca.className='mouth';

document.getElementById('hat').classList.add('hidden');
document.getElementById('crown').classList.add('hidden');
document.getElementById('glasses').classList.add('hidden');

if(seleccion.ojos==='ojos2'){
document.getElementById('glasses').classList.remove('hidden');
}

if(seleccion.ojos==='ojos3'){
ojos.forEach(o=>{
o.style.width='45px';
o.style.height='45px';
});
}else{
ojos.forEach(o=>{
o.style.width='30px';
o.style.height='30px';
});
}

if(seleccion.ojos==='ojos4'){
ojos.forEach(o=>o.classList.add('evil-eye'));
}

if(seleccion.boca==='boca2'){
boca.classList.add('teeth');
}

if(seleccion.boca==='boca3'){
boca.classList.add('tongue');
}

if(seleccion.accesorio==='gorro'){
document.getElementById('hat').classList.remove('hidden');
}

if(seleccion.accesorio==='corona'){
document.getElementById('crown').classList.remove('hidden');
}

if(seleccion.accesorio==='lentes'){
document.getElementById('glasses').classList.remove('hidden');
}

}

actualizarMonstruo();

</script>

<?php include '../includes/footer.php'; ?>