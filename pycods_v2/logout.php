<?php
session_start();
session_destroy();
header("Location: /pycods_v2/login.php");
?>
