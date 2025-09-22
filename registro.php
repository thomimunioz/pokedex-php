<?php

include 'mysql.php';

if (isset($_POST['submit'])) {
    if (
        !empty($_POST['nombre']) &&
        !empty($_POST['apellido']) &&
        !empty($_POST['mail']) &&
        !empty($_POST['password']) &&
        !empty($_POST['id_rol'])
    ) {
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $mail = $_POST['mail'];
        $password = $_POST['password'];
        $id_rol = $_POST['id_rol'];
    }

    $validarUsuarioExistente = "SELECT id FROM usuario WHERE mail = ?";
    $stmt_validarUsuarioExistente = mysqli_prepare($connect, $validarUsuarioExistente);
    mysqli_stmt_bind_param($stmt_validarUsuarioExistente, "s", $mail);
    mysqli_stmt_execute($stmt_validarUsuarioExistente);
    $result = mysqli_stmt_get_result($stmt_validarUsuarioExistente);
    if (mysqli_num_rows($result) > 0) {
        $error = "El usuario ya existe";
    } else {
        $sql = "INSERT INTO usuario (nombre, apellido, mail, password, id_rol)
            VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($connect, $sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $nombre, $apellido, $mail, $password, $id_rol);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: login.php");
        exit;
    }
    mysqli_stmt_close($stmt_validarUsuarioExistente);

}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 450px;">
        <h2 class="card-title text-center mb-4">Crear Cuenta</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="registro.php" method="POST">
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>

            <div class="mb-3">
                <label for="apellido" class="form-label">Apellido</label>
                <input type="text" class="form-control" id="apellido" name="apellido" required>
            </div>

            <div class="mb-3">
                <label for="mail" class="form-label">Correo electrónico</label>
                <input type="email" class="form-control" id="mail" name="mail" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <div class="mb-3">
                <label for="id_rol" class="form-label">Rol</label>
                <select class="form-select" id="id_rol" name="id_rol" required>
                    <option value="">-- Selecciona --</option>
                    <option value="1">Admin</option>
                    <option value="2">Usuario</option>
                </select>
            </div>

            <button type="submit" name="submit" class="btn btn-success w-100">Registrarse</button>
        </form>

        <p class="mt-3 text-center">
            ¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
