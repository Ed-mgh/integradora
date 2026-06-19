<?php
    define('APP_PATH', $_SERVER['DOCUMENT_ROOT'] . '/refaccionaria');
    require_once APP_PATH . '/clases/login.php';

session_start();

$usuario = $_POST['usuario'] ?? '';
$pass = $_POST['pass'] ??'';

$login = new Login($usuario, $pass);

if ($login->validar()){
    if ($_SESSION['validada'] == 1 && $_SESSION['bandera'] == 1){
        header("Location: ../index2.php");
    } else if ($_SESSION['validada'] == 1 && $_SESSION['bandera'] ==2){
        header("location: ../index3.php");
    } else {
    header("location: ../index.html");
    }
    exit;
} else {
    header("Location: ../login.html?error=1");
    exit;
}
?>