<?php
$ruta = 'datos/incidencias.json';

$contenido = file_get_contents($ruta);
$incidencias = json_decode($contenido, true);

$error = '';

if ($contenido === false || !is_array($incidencias)) {
    $error = 'No se pudieron cargar las incidencias.';
} else if (empty($incidencias)) {
    $error = 'No hay incidencias registradas.';
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viogén Simplificado</title>
</head>
<body>
    <h1>Incidencias registradas</h1>
    <?php if ($error): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php else: ?>
        <?php foreach ($incidencias as $incidencia): ?>
            <ul>
                <li><strong>Nombre de la víctima:</strong> <?= htmlspecialchars($incidencia['victima'] ?: 'Desconocida/o', ENT_QUOTES, 'UTF-8'); ?></li>
                <li><strong>Nombre del agresor:</strong> <?= htmlspecialchars($incidencia['agresor'] ?: 'Desconocida/o', ENT_QUOTES, 'UTF-8'); ?></li>
                <li><strong>Fecha:</strong> <?= htmlspecialchars($incidencia['fecha'], ENT_QUOTES, 'UTF-8'); ?></li>
                <li><strong>Descripción:</strong> <?= htmlspecialchars($incidencia['descripcion'], ENT_QUOTES, 'UTF-8'); ?></li>
            </ul>
        <?php endforeach; ?>
    <?php endif; ?>

    <a href="index.php">Volver al inicio</a>
</body>
</html>