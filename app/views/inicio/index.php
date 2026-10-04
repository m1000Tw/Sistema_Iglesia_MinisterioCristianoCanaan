<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Sistema Iglesia</title>
</head>

<body>

<h1>Sistema de Gestión Cristiana</h1>

<p>
    <strong>Base de datos conectada:</strong>
    <?= htmlspecialchars($resumen['base_datos']) ?>
</p>

<hr>

<p>Miembros: <?= $resumen['miembros'] ?></p>
<p>Equipos: <?= $resumen['equipos'] ?></p>
<p>Eventos: <?= $resumen['eventos'] ?></p>
<p>Asistencias: <?= $resumen['asistencias'] ?></p>

</body>

</html>