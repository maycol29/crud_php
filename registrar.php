<?php
session_start();

$email = $_POST['email'];
$password = $_POST['password'];
$repitPassword = $_POST['repitPassword'];

if ($password !== $repitPassword) {
    $_SESSION['error_signup'] = "Las contraseñas no coinciden";
    $_SESSION['mostrar_signup'] = true;
    header("Location: index.php");
    exit();
}

$_SESSION['usuario_registrado'] = $email;
$_SESSION['password_registrado'] = $password;

$_SESSION['success'] = "Usuario registrado correctamente";
$_SESSION['mostrar_signup'] = true;

header("Location: index.php");
exit();