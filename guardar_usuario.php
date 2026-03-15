<?php

include("db.php");

if (isset($_POST['guardar_usuario'])) {

    $correo = $_POST['correo'];
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    # VALIDAR CAMPOS VACIOS
    if (empty($correo) || empty($usuario) || empty($password)) {

        $_SESSION['mensaje'] = "Todos los campos son obligatorios";
        $_SESSION['mensaje_tipo'] = "danger";

        header("Location: dashboard.php");
        exit();
    }

    $query = "INSERT INTO usuarios(correo,nombre_usuario,contraseña)
VALUES('$correo','$usuario','$password')";

    $result = mysqli_query($conexion, $query);

    if (!$result) {
        die("Error al guardar: " . mysqli_error($conexion));
    }

    $_SESSION['mensaje'] = "Usuario guardado correctamente";
    $_SESSION['mensaje_tipo'] = "success";

    header("Location: dashboard.php");
}
