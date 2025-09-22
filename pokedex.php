<?php
include 'mysql.php';
session_start();

$sql_user = "SELECT u.*, r.rol AS nombre_rol
             FROM usuario u
             JOIN rol r ON u.id_rol = r.id
             WHERE u.id = ?";
$stmt_user = mysqli_prepare($connect, $sql_user);
mysqli_stmt_bind_param($stmt_user, "i", $_SESSION["id"]);
mysqli_stmt_execute($stmt_user);
$result_user = mysqli_stmt_get_result($stmt_user);
$user = mysqli_fetch_assoc($result_user);
mysqli_stmt_close($stmt_user);

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

if (
        !empty($_POST['numero']) &&
        !empty($_POST['nombre']) &&
        !empty($_POST['tipo']) &&
        !empty($_POST['descripcion']) &&
        isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK &&
        !empty($_POST['altura']) &&
        !empty($_POST['peso']) &&
        !empty($_POST['habilidad']) &&
        !empty($_POST['genero'])
)   {
    $numero = $_POST['numero'];
    $nombre = $_POST['nombre'];
    $tipo = $_POST['tipo'];
    $descripcion = $_POST['descripcion'];
    $imagen = null;
    $altura = $_POST['altura'];
    $peso = $_POST['peso'];
    $habilidad = $_POST['habilidad'];
    $genero = $_POST['genero'];


    if(isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK){
        $directorio = "img/";
        $nombreArchivo = basename($_FILES['img']['name']);
        $rutaDestino = $directorio . $nombreArchivo;

        if (move_uploaded_file($_FILES['img']['tmp_name'], $rutaDestino)) {
            $imagen = $rutaDestino;
        } else {
            die("Error al subir el archivo");
        }
    }

    $sql = "INSERT INTO pokemon (numero, nombre, tipo, descripcion, img, altura, peso, habilidad, genero) VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param($stmt, "issssddss", $numero, $nombre, $tipo, $descripcion, $imagen, $altura, $peso, $habilidad, $genero);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("location: pokedex.php");
    exit;
}

// ELIMINAR POKEMON
if (isset($_POST['delete_id'])){
    $id = $_POST['delete_id'];
    $sql = "DELETE FROM pokemon WHERE id=?";
    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

$tablaResultados = "";
$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : "";

$sql = "SELECT * FROM pokemon
            WHERE nombre LIKE ?
            OR tipo LIKE ?
            OR CAST(numero AS CHAR) LIKE ?";

    $stmt = mysqli_prepare($connect, $sql);
    $param = "%".$busqueda."%";
    mysqli_stmt_bind_param($stmt, "sss", $param, $param, $param);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    $tablaResultados .= "<table class='table table-striped'>";

    $tablaResultados .=
            "<thead><tr>
            <th>Nombre</th>
            <th>Tipo</th>
            <th>Número</th>
            <th>Imagen</th>
            <th>Acciones</th>
            </tr></thead>";

    $tablaResultados .= "<tbody>";
    foreach ($data as $row) {
        $tablaResultados .= "<tr>";
        $tablaResultados .= "<td>" . htmlspecialchars($row['nombre']) . "</td>";
        $tablaResultados .= "<td>" . htmlspecialchars($row['tipo']) . "</td>";
        $tablaResultados .= "<td>" . $row['numero'] . "</td>";
        $tablaResultados .= "<td><img src='" . htmlspecialchars($row['img']) . "' width='100' height='100'></td>";
        $tablaResultados .= "<td>";
        $tablaResultados .= "
        <form action='detalle.php' method='GET' style='display:inline;'>
            <input type='hidden' name='detalle_id' value='" . $row['id'] . "'>
            <button type='submit' class='btn btn-success btn-sm'>Detalle</button>
        </form>";

        if($_SESSION['id_rol'] == 1) {
            $tablaResultados .= "        
            <form action='pokedex.php' method='POST' style='display:inline;'>
                <input type='hidden' name='delete_id' value='" . $row['id'] . "'>
                <button type='submit' class='btn btn-danger btn-sm'>Eliminar</button>
            </form>
            <form action='modificar.php' method='GET' style='display:inline;'>
                <input type='hidden' name='modificar_pokemon' value='" . $row['id'] . "'>
                <button type='submit' class='btn btn-primary btn-sm'>Modificar</button>
            </form>";
        }

        $tablaResultados .= "</td>";
        $tablaResultados .= "</tr>";
    }
    $tablaResultados .= "</tbody></table>";
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        table.table td,
        table.table th {
            text-align: center;
            vertical-align: middle;
        }
    </style>

    <title>Pokedex</title>
</head>
<body>

<nav class="navbar navbar-light bg-light mb-4">
    <div class="container-fluid">
        <span class="navbar-text">
            Hola, <?= htmlspecialchars($user['nombre']) ?> &nbsp;|&nbsp; Rol: <?= $user['nombre_rol'] ?>
        </span>
        <form action="logout.php" method="POST" style="display:inline;">
            <button type="submit" class="btn btn-danger">Cerrar sesión</button>
        </form>
    </div>
</nav>


<div class="container my-4">
    <h1 class="mb-3">Buscar Pokemon</h1>
    <form class="d-flex" action="pokedex.php" method="GET">
        <input class="form-control me-2" type="text" name="busqueda" placeholder="¡Busca un Pokemon por nombre, tipo o número!">
        <button class="btn btn-primary" type="submit">Buscar</button>
    </form>
</div>

    <div class="card p-4 mb-5">
        <h2 class="mb-3">Agregar Pokemon</h2>
        <form action="pokedex.php" method="POST" enctype="multipart/form-data">
            <div class="row mb-3">
                <div class="col-md-2">
                    <label class="form-label">Número</label>
                    <input type="number" name="numero" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tipo</label>
                    <select name="tipo" class="form-select" required>
                        <option value="">-- Selecciona --</option>
                        <option value="Planta">Planta</option>
                        <option value="Fuego">Fuego</option>
                        <option value="Agua">Agua</option>
                        <option value="Electrico">Eléctrico</option>
                        <option value="Lucha">Lucha</option>
                        <option value="Tierra">Tierra</option>
                        <option value="Normal">Normal</option>
                        <option value="Psíquico">Psíquico</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <input type="text" name="descripcion" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Imagen</label>
                <input type="file" name="img" class="form-control" accept="image/*" required>
            </div>

            <div class="row mb-3">
                <div class="col-md-2">
                    <label class="form-label">Altura</label>
                    <input type="number" step="0.01" name="altura" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Peso</label>
                    <input type="number" step="0.01" name="peso" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Habilidad</label>
                    <input type="text" name="habilidad" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Género</label>
                    <select name="genero" class="form-select" required>
                        <option value="">-- Selecciona --</option>
                        <option value="Masculino">Masculino</option>
                        <option value="Femenino">Femenino</option>
                        <option value="Indeterminado">Indeterminado</option>
                    </select>
                </div>
            </div>

            <button class="btn btn-success" type="submit">Agregar</button>
        </form>
    </div>

    <?= $tablaResultados?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
