<?php
require __DIR__ . '/db.php';


$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
$servicio = isset($_POST['servicio']) ? trim($_POST['servicio']) : '';
$fecha = isset($_POST['fecha']) ? trim($_POST['fecha']) : '';
$hora = isset($_POST['hora']) ? trim($_POST['hora']) : '';


function volver($msg){
echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><link rel="stylesheet" href="style.css"><title>Error</title></head><body class="container">';
echo '<div class="card"><h2>❌ ' . htmlspecialchars($msg) . '</h2><p><a href="index.php">Volver</a></p></div>';
echo '</body></html>';
exit;
}


if (!$nombre || !$telefono || !$servicio || !$fecha || !$hora) {
volver('Datos incompletos.');
}


if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha) || !preg_match('/^\d{2}:\d{2}$/', $hora)) {
volver('Fecha u hora con formato inválido.');
}


// Validaciones de negocio
$tsSel = strtotime($fecha . ' ' . $hora);
$tsNow = time();
if ($tsSel <= $tsNow) {
volver('No podés reservar en el pasado.');
}


$dow = (int)date('N', strtotime($fecha));
if ($dow === 7) volver('Domingo cerrado, elegí otro día.');


$hInt = (int)substr($hora, 0, 2);
if ($hInt < 9 || $hInt > 18) volver('Horario fuera de atención (09:00–18:00).');


// Chequear disponibilidad (race condition safe)
$stmt = $conn->prepare('SELECT id FROM turnos WHERE fecha = ? AND hora = ? LIMIT 1');
$stmt->bind_param('ss', $fecha, $hora);
$stmt->execute();
$existe = $stmt->get_result()->num_rows > 0;
if ($existe) volver('Ese turno ya está ocupado. Volvé y elegí otro horario.');


// Insertar
$stmt = $conn->prepare('INSERT INTO turnos (nombre, telefono, fecha, hora, servicio) VALUES (?, ?, ?, ?, ?)');
$stmt->bind_param('sssss', $nombre, $telefono, $fecha, $hora, $servicio);
$stmt->execute();


// Mostrar confirmación + cuenta regresiva
$fechaHoraISO = $fecha . 'T' . $hora . ':00';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Turno reservado</title>
<link rel="stylesheet" href="style.css">
<script defer src="script.js"></script>
</head>
<body>
<main class="container">
<section class="card">
<h1>✅ ¡Turno reservado!</h1>
<p><strong><?php echo htmlspecialchars($nombre); ?></strong>, tu turno de <strong><?php echo htmlspecialchars($servicio); ?></strong> es el <strong><?php echo htmlspecialchars($fecha); ?></strong> a las <strong><?php echo htmlspecialchars($hora); ?></strong>.</p>
<div id="countdown" class="countdown">Cargando cuenta regresiva…</div>
<p><a href="index.php">Reservar otro turno</a> · <a href="admin.php">Ver agenda</a></p>
</section>
</main>


<script>
// Iniciamos la cuenta regresiva con la fecha/hora confirmada
document.addEventListener('DOMContentLoaded', function(){
startCountdown('<?php echo $fechaHoraISO; ?>');
});
</script>
</body>
</html>