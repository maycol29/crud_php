<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <!-- WRAPPER  =  ENVOLTURA -->
    <div class="wrapper">
        <div class="title-text">
            <div class="title login">
                Inicio Sessión
            </div>

            <!-- Separamos los div -->
            <div class="title signup">
                Formulario Registrarse
            </div>
        </div>

        <!-- Contenedor de Formulario -->
        <div class="form-container">

            <!-- Controles deslizantes -->
            <div class="slide-controls">
                <input type="radio" name="slide" id="login" checked>
                <input type="radio" name="slide" id="signup">
                <label for="login" class="slide login">Iniciar Session</label>
                <label for="signup" class="slide signup">Registrarse</label>
                <div class="slider-tab"></div>
            </div>

            <!-- Forma Interno -->
            <div class="form-inner">

                <!-- Formulario Login -->
                <form action="validar.php" method="POST" class="login">

                    <!-- FIELD = CAMPO -->
                    <div class="field">
                        <input name="usuario" placeholder="Direccion Email" required>
                    </div>

                    <!-- Separamos los div -->
                    <div class="field">
                        <input type="password" name="password" placeholder="Contraseña" required>
                    </div>

                    <!-- Separamos los div -->
                    <div class=" field btn">
                        <div class="btn-layer"></div>
                        <input type="submit" value="Ingresar">
                    </div>

                    <!-- Separamos los div -->
                    <div class="signup-login">
                        <?php
                        if (isset($_SESSION['error'])) {
                            echo "<p style='color:red'>" . $_SESSION['error'] . "</p>";
                            unset($_SESSION['error']);
                        }
                        ?>
                    </div>
                </form>

                <!-- Formulario Signup -->
                <form action="registrar.php" method="POST" class="signup">
                    <div class="field">
                        <input type="email" name="email" placeholder="Direccion Correo" required>
                    </div>

                    <div class="field">
                        <input type="password" name="password" placeholder="Contraseña" required>
                    </div>

                    <div class="field">
                        <input type="password" name="repitPassword" placeholder="Confirmar Contraseña" required>
                    </div>

                    <div class="field btn">
                        <div class="btn-layer"></div>
                        <input type="submit" value="Registrarse">
                    </div>
                    <div class="signup-login">
                        <?php
                        if (isset($_SESSION['error_signup'])) {
                            echo "<p style='color:red'>" . $_SESSION['error_signup'] . "</p>";
                            unset($_SESSION['error_signup']);
                        }

                        if (isset($_SESSION['success'])) {
                            echo "<p style='color:green'>" . $_SESSION['success'] . "</p>";
                            unset($_SESSION['success']);
                        }
                        ?>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script src="js/app.js"></script>

  

   

</body>

</html>