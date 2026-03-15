<?php

include('db.php');

if (isset($_POST['guardar_tarea'])) {
    // RECOGEMOS LOS VALORES DE TITULO Y DESCRIPCION
    $titulo = $_POST['title'];
    $descripcion = $_POST['description'];
    // almacenamos en una variable la funcion de inserccion ala base de datos
    $query = "INSERT INTO tareas(title,description) VALUES('$titulo','$descripcion')";

    $result = mysqli_query($conexion, $query);

    if (!$result) {
        die('Error al guardar la tarea: ' . mysqli_error($conexion));
    }

    $_SESSION['mensaje'] = 'Tarea Guardada Correctamente';
    $_SESSION['mensaje_tipo'] = 'success';
    header("Location: dashboard.php");
}
?>
