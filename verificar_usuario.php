<?php

include("db.php");

if (isset($_GET['usuario'])) {

    $usuario = $_GET['usuario'];

    $sql = "SELECT * FROM usuarios WHERE nombre_usuario='$usuario'";
    $resultado = mysqli_query($conexion, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        echo "existe";
    } else {
        echo "no";
    }
}
