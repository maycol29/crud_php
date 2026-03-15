<?php

include("db.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM usuarios WHERE id=$id";
    $result = mysqli_query($conexion, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);

        $correo = $row['correo'];
        $usuario = $row['nombre_usuario'];
    }
}

if (isset($_POST['update'])) {

    $id = $_GET['id'];

    $correo = $_POST['correo'];
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    if (empty($correo) || empty($usuario)) {
        $_SESSION['mensaje'] = "No puedes dejar campos vacíos";
        $_SESSION['mensaje_tipo'] = "danger";
    } else {

        $query = "UPDATE usuarios 
SET correo='$correo',
nombre_usuario='$usuario',
contraseña='$password'
WHERE id=$id";

        mysqli_query($conexion, $query);

        $_SESSION['mensaje'] = "Usuario actualizado correctamente";
        $_SESSION['mensaje_tipo'] = "warning";

        header("Location: dashboard.php");
        exit();
    }
}
?>

<?php include("includes/header.php"); ?>

<div class="container p-4">

    <div class="col-md-4 mx-auto">

        <div class="card">

            <div class="card-header text-center bg-dark text-white">
                <h4>Editar Usuario</h4>
            </div>

            <div class="card-body">

                <form action="editar_usuario.php?id=<?php echo $_GET['id']; ?>" method="POST">

                    <div class="mb-3">
                        <label>Correo</label>
                        <input type="email" name="correo" class="form-control"
                            value="<?php echo isset($correo) ? $correo : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Usuario</label>
                        <input type="text" name="usuario" class="form-control"
                            value="<?php echo isset($usuario) ? $usuario : ''; ?>" required>
                            
                    </div>

                    <div class="mb-3">
                        <label>Contraseña</label>
                        <input type="password" name="password" class="form-control"
                            placeholder="Nueva contraseña">
                    </div>

                    <button class="btn btn-success w-100" name="update">
                        Actualizar
                    </button>

                </form>

            </div>
        </div>

    </div>

</div>




<?php include("includes/footer.php"); ?>