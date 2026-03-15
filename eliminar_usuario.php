<?php

include("db.php");

if(isset($_GET['id'])){

$id = $_GET['id'];

$query = "DELETE FROM usuarios WHERE id=$id";

$result = mysqli_query($conexion,$query);

$_SESSION['mensaje']="Usuario eliminado";
$_SESSION['mensaje_tipo']="danger";

header("Location: dashboard.php");

}

?>