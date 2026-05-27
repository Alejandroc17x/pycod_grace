<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
if(!isset($_SESSION['usuario'])){
    header("Location: /pycods_v2/login.php");
    exit;
}
?>
