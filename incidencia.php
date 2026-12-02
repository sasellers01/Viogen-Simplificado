<?php
// Inicializar las variables
$victima = '';
$agresor = '';
$fecha = '';
$descripcion = '';
$errores = [];
$incidenciaGuardada = false;

// Al pulsar enviar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $victima = $_POST['victima'] ?? '';
    $agresor = $_POST['agresor'] ?? '';
    $fecha = $_POST['fecha'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';

    if (mb_strlen($descripcion, 'UTF-8') < 10) {
        $errores['descripcion'] = 'La descripción debe tener al menos 10 caracteres';
    }

    if (!(preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $fecha, $matches) && checkdate((int)$matches[2], (int)$matches[3], (int)$matches[1]) && $fecha <= date('Y-m-d'))) {
        $errores['fecha'] = 'La fecha no es válida';
    }

    if (!$errores) {
        $nueva_incidencia = [
            'victima' => $victima,
            'agresor' => $agresor,
            'fecha' => $fecha,
            'descripcion' => $descripcion
        ];

        $error_guardado = guardarIncidencia($nueva_incidencia); 

        if ($error_guardado !== null) {
            $errores['archivo'] = $error_guardado;
        } else {
            $incidenciaGuardada = true;
        }
    }
}

function guardarIncidencia($nuevaIncidencia) {
    $ruta = 'datos/incidencias.json';

    $contenido = file_get_contents($ruta);

    if ($contenido === false) {
        return 'No se pudo leer el archivo de incidencias';
    }

    $incidencias = json_decode($contenido, true);

    if (!is_array($incidencias)) {
        return 'El archivo de incidencias contiene datos inválidos';
    }

    $incidencias[] = $nuevaIncidencia;

    $json = json_encode($incidencias, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    if ($json === false) {
        return 'No se pudieron convertir las incidencias a JSON';
    }

    $resultado = file_put_contents($ruta, $json, LOCK_EX);

    if ($resultado === false) {
        return 'No se pudo guardar la incidencia';
    }

    return null;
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
    <?php if ($incidenciaGuardada): ?>
        <h1>Resumen de incidencia</h1>

        <ul>
            <li><strong>Nombre de la víctima:</strong> <?= htmlspecialchars($victima ?: 'Sin especificar', ENT_QUOTES, 'UTF-8') ?></li>
            <li><strong>Nombre del agresor:</strong> <?= htmlspecialchars($agresor ?: 'Sin especificar', ENT_QUOTES, 'UTF-8') ?></li>
            <li><strong>Fecha:</strong> <?= htmlspecialchars($fecha ?? '', ENT_QUOTES, 'UTF-8') ?></li>
            <li><strong>Descripción:</strong> <?= htmlspecialchars($descripcion ?? '', ENT_QUOTES, 'UTF-8') ?></li>
        </ul>

        <a href="incidencia.php">Registrar otra incidencia</a>
    <?php else: ?>
        <h1>Formulario de incidencia</h1>

        <form method="POST" action="incidencia.php">
            <?php if (isset($errores['archivo'])): ?>
                <p><?= htmlspecialchars($errores['archivo'], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <label for="victima">Nombre de la víctima:</label>
            <input type="text" id="victima" name="victima"
            value="<?= htmlspecialchars($victima ?? '', ENT_QUOTES, 'UTF-8'); ?>"><br>

            <label for="agresor">Nombre del agresor:</label>
            <input type="text" id="agresor" name="agresor"
            value="<?= htmlspecialchars($agresor ?? '', ENT_QUOTES, 'UTF-8'); ?>"><br>

            <label for="fecha">Fecha:</label>
            <input type="date" id="fecha" name="fecha"
            value="<?= htmlspecialchars($fecha ?? '', ENT_QUOTES, 'UTF-8'); ?>"><br>
            <?php if (isset($errores['fecha'])): ?>
                <p><?= htmlspecialchars($errores['fecha'], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion"><?= htmlspecialchars($descripcion ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea><br>
            <?php if (isset($errores['descripcion'])): ?>
                <p><?= htmlspecialchars($errores['descripcion'], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <button type="submit">Enviar</button>
        </form>
    <?php endif; ?>
    
    <a href="index.php">Volver al inicio</a>
</body>
</html>