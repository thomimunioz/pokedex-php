<?php

include 'mysql.php';

if (isset($_GET['detalle_id'])) {
    $id = $_GET['detalle_id'];
    $sql = "SELECT * FROM pokemon WHERE id = ?";
    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    $row = $data[0];
}

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle Pokemon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <?php if ($row): ?>
        <div class="card shadow-lg" style="max-width: 500px; width: 100%;">
            <div class="card-header bg-primary text-white text-center">
                <h3 class="mb-0"><?= htmlspecialchars($row['nombre']) ?> (#<?= $row['numero'] ?>)</h3>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <img src="<?= htmlspecialchars($row['img']) ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($row['nombre']) ?>" style="max-height: 200px;">
                </div>
                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item"><strong>Tipo:</strong> <?= htmlspecialchars($row['tipo']) ?></li>
                    <li class="list-group-item"><strong>Descripción:</strong> <?= htmlspecialchars($row['descripcion']) ?></li>
                    <li class="list-group-item"><strong>Altura:</strong> <?= htmlspecialchars($row['altura']) ?> m</li>
                    <li class="list-group-item"><strong>Peso:</strong> <?= htmlspecialchars($row['peso']) ?> kg</li>
                    <li class="list-group-item"><strong>Habilidad:</strong> <?= htmlspecialchars($row['habilidad']) ?></li>
                    <li class="list-group-item"><strong>Género:</strong> <?= htmlspecialchars($row['genero']) ?></li>
                </ul>
                <div class="text-center">
                    <a href="pokedex.php" class="btn btn-secondary">Volver a Pokedex</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-danger text-center">
            Pokemon no encontrado.
        </div>
        <div class="text-center mt-3">
            <a href="pokedex.php" class="btn btn-secondary">Volver a Pokedex</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>