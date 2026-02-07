<?php
// ===============================
// Capa de Procesos: Búsqueda por nombre de serie
// ===============================
$serieBuscada = "Under the Dome"; //  AQUÍ cambias el nombre
$apiUrl = "https://api.tvmaze.com/search/shows?q=" . urlencode($serieBuscada);

$response = file_get_contents($apiUrl);
$data = json_decode($response, true);

// Tomamos el primer resultado
$show = $data[0]['show'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Búsqueda de Series - TVMaze</title>
    <style>
        body {
            font-family: Arial;
            background: #555454;
            text-align: center;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            display: inline-block;
            margin-top: 40px;
            width: 450px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .poster {
            width: 250px;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        p {
            text-align: left;
        }
    </style>
</head>
<body>

<div class="card">
    <h1><?php echo $show['name']; ?></h1>

    <img src="<?php echo $show['image']['medium']; ?>" class="poster">

    <p><strong>Idioma:</strong> <?php echo $show['language']; ?></p>

    <p><strong>Géneros:</strong>
        <?php echo implode(", ", $show['genres']); ?>
    </p>

    <p><strong>Estado:</strong> <?php echo $show['status']; ?></p>

    <p><strong>Estreno:</strong> <?php echo $show['premiered']; ?></p>

    <p><strong>Calificación:</strong> ⭐ <?php echo $show['rating']['average']; ?></p>

    <p><strong>Resumen:</strong></p>
    <p><?php echo strip_tags($show['summary']); ?></p>
</div>

</body>
</html>