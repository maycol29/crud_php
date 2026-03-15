<?php
session_start();

$email = $_POST['usuario'];
$password = $_POST['password'];

if (!isset($_SESSION['usuario_registrado'])) {
    $_SESSION['error'] = "No hay usuario registrado";
    header("Location: index.php");
    exit();
}

if (
    $email === $_SESSION['usuario_registrado'] &&
    $password === $_SESSION['password_registrado']
) {
    $_SESSION['usuario'] = $email;
    header("Location: dashboard.php");
    exit();
} else {
    $_SESSION['error'] = "Correo o contraseña incorrectos";
    header("Location: index.php");
    exit();
}
?>