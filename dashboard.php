<?php include('db.php'); ?>
<?php include("includes/header.php"); ?>

<main class="container p-4">
    <div class="row mb-4 ">
        <div class="col text-center">
            <h1 class="display-4">SISTEMA DE USUARIOS</h1>
        </div>
    </div>
    <div class="row">

        <div class="col-md-4">

            <?php if (isset($_SESSION['mensaje'])) { ?>

                <div class="alert alert-<?= $_SESSION['mensaje_tipo'] ?> alert-dismissible fade show">

                    <?= $_SESSION['mensaje'] ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                </div>

            <?php session_unset();
            } ?>

            <div class="card card-body">

                <form action="guardar_usuario.php" method="POST" id="formUsuario">

                    <div class="mb-3">
                        <label>Correo</label>
                        <input type="email" name="correo" id="correo" class="form-control" placeholder="Correo">
                        <small id="errorCorreo" class="text-danger"></small>
                    </div>

                    <div class="mb-3">
                        <label>Nombre Usuario</label>
                        <input type="text" name="usuario" id="usuario" class="form-control" placeholder="Nombre Usuario">
                        <small id="errorUsuario" class="text-danger"></small>
                    </div>

                    <div class="mb-3">
                        <label>Contraseña</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Contraseña">
                        <small id="errorPassword" class="text-danger"></small>
                    </div>

                    <div class="mb-3">
                        <label>Repetir Contraseña</label>
                        <input type="password" id="repit" class="form-control" placeholder="Repetir Contraseña">
                        <small id="errorRepit" class="text-danger"></small>
                    </div>

                    <button class="btn btn-success w-100" id="btnGuardar" name="guardar_usuario" disabled>
                        Guardar
                    </button>
                </form>

            </div>
            <?php
            unset($_SESSION['correo_temp']);
            unset($_SESSION['usuario_temp']);
            ?>
        </div>

        <div class="col-md-8">

            <table class="table table-dark table-bordered">

                <thead>

                    <tr>
                        <th>Correo</th>
                        <th>Usuario</th>
                        <th>Contraseña</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    <?php

                    $query = "SELECT * FROM usuarios";

                    $result = mysqli_query($conexion, $query);

                    while ($row = mysqli_fetch_assoc($result)) { ?>

                        <tr>

                            <td><?php echo $row['correo'] ?></td>
                            <td><?php echo $row['nombre_usuario'] ?></td>
                            <td>******</td>
                            <td><?php echo $row['fecha_creacion'] ?></td>

                            <td>

                                <a href="editar_usuario.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="eliminar_usuario.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">
                                    <i class="fas fa-trash"></i>
                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>




</main>

<script src="js/validaciones.js"></script>

<?php include("includes/footer.php"); ?>