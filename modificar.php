<?php

include 'mysql.php';
session_start();

if (!isset($_SESSION['id']) || $_SESSION['id_rol'] != 1) {
    header("Location: login.php");
    exit;
}

if(isset($_GET['modificar_pokemon'])) {
    $id = $_GET['modificar_pokemon'];
    $sql = "SELECT * FROM pokemon
            WHERE id = ?";
    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    $sqlTipos = "SELECT DISTINCT tipo FROM pokemon";
    $resTipos = mysqli_query($connect, $sqlTipos);
    $tipos = mysqli_fetch_all($resTipos, MYSQLI_ASSOC);

    $sqlGeneros = "SELECT DISTINCT genero FROM pokemon";
    $resGeneros = mysqli_query($connect, $sqlGeneros);
    $generos = mysqli_fetch_all($resGeneros, MYSQLI_ASSOC);


    $row = $data[0];

}

?>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $numero = $_POST['numero'];
    $nombre = $_POST['nombre'];
    $tipo = $_POST['tipo'];
    $descripcion = $_POST['descripcion'];
    $altura = $_POST['altura'];
    $peso = $_POST['peso'];
    $habilidad = $_POST['habilidad'];
    $genero = $_POST['genero'];


    if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK){
        $directorio = "img/";
        $nombreArchivo = basename($_FILES['img']['name']);
        $rutaDestino = $directorio . $nombreArchivo;
        if (move_uploaded_file($_FILES['img']['tmp_name'], $rutaDestino)) {
            $imagen = $rutaDestino;
        } else {
            die("Error al subir el archivo");
        }
    } else {
        $imagen = $_POST['img_actual'];
    }

    $sql = "UPDATE pokemon
            SET numero = ?, nombre = ?,
            tipo = ?, descripcion = ?, altura = ?, peso = ?, habilidad = ?,
            genero = ?, img = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param($stmt, "isssddsssi", $numero, $nombre, $tipo, $descripcion, $altura, $peso, $habilidad, $genero, $imagen, $id);
    mysqli_stmt_execute($stmt);
    mysqli_close($connect);

    header("Location: pokedex.php");
    exit;
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Pokemon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Modificar Pokemon</h2>
        </div>
        <div class="card-body">
            <form action="modificar.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">

                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Número</label>
                        <input type="number" name="numero" class="form-control" value="<?= $row['numero'] ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="<?= $row['nombre'] ?>" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select" required>
                            <option value="<?= htmlspecialchars($row['tipo'])?>" selected><?= htmlspecialchars($row['tipo'])?></option>
                            <?php foreach ($tipos as $tipo):
                                $tname = $tipo['tipo'];
                                if ($tname === $row['tipo']) continue;
                                ?>
                                <option value="<?= htmlspecialchars($tname)?>"><?= htmlspecialchars($tname)?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <input type="text" name="descripcion" class="form-control" value="<?= $row['descripcion'] ?>" required>
                </div>

                <div class="row mb-3 align-items-center">
                    <div class="col-md-4">
                        <p class="mb-1">Imagen actual:</p>
                        <img src="<?= $row['img'] ?>" alt="Imagen de <?= $row['nombre'] ?>" class="img-fluid rounded" width="150">
                        <input type="hidden" name="img_actual" value="<?= $row['img'] ?>">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Nueva Imagen</label>
                        <input type="file" name="img" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-2">
                        <label class="form-label">Altura</label>
                        <input type="number" step="0.01" name="altura" class="form-control" value="<?= $row['altura'] ?>" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Peso</label>
                        <input type="number" step="0.01" name="peso" class="form-control" value="<?= $row['peso'] ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Habilidad</label>
                        <input type="text" name="habilidad" class="form-control" value="<?= $row['habilidad'] ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Género</label>
                        <select name="genero" class="form-select" required>
                            <option value="<?= htmlspecialchars($row['genero'])?>" selected><?= htmlspecialchars($row['genero'])?></option>
                            <?php foreach ($generos as $genero):
                                $gname = $genero['genero'];
                                if ($gname === $row['genero']) continue;
                                ?>
                                <option value="<?= htmlspecialchars($gname)?>"><?= htmlspecialchars($gname)?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success">Modificar</button>
                    <a href="pokedex.php" class="btn btn-secondary ms-2">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
