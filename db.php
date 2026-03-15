
<?php

/*$server = 'localhost:3306';
$username = 'root';
$password = '';
$database = 'bd_sistema_login';

try {
    $conexion = new PDO("mysql:host=$server;dbname=$database;", $username, $password);
    echo "<h1>Conexion exitosa</h1>";
} catch (PDOException $ex) {
    echo "<h1> Algo Fallo : " . $ex->getMessage() . "</h1>";
    die('Conexio fallida : ' . $ex->getMessage());
}*/




if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$conexion = mysqli_connect(
    'localhost',
    'root',
    '',
    'bd_sistema_login'
) or die(mysqli_connect_error());





?>