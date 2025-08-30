<?php
require __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');


$fecha = isset($_GET['fecha']) ? trim($_GET['fecha']) : '';
if (!$fecha || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
http_response_code(400);
echo json_encode(['error' => 'Fecha inválida']);
exit;
}


// Cerrar domingos
$ts = strtotime($fecha);
$dow = (int)date('N', $ts); // 1=lun ... 7=dom
if ($dow === 7) {
echo json_encode([
'closed' => true,
'message' => 'Domingo cerrado',
'available' => [],
'booked' => []
]);
exit;
}


// Generar horarios base 09:00–18:00 (en puntos de 60 minutos)
$horasBase = [];
for ($h = 9; $h <= 18; $h++) {
$horasBase[] = sprintf('%02d:00', $h);
}


// Quitar horas pasadas si la fecha es hoy
$hoy = date('Y-m-d');
if ($fecha === $hoy) {
$horaActual = (int)date('H');
$horasBase = array_values(array_filter($horasBase, function($hh) use ($horaActual){
return (int)substr($hh, 0, 2) > $horaActual; // sólo horas futuras
}));
}


// Traer turnos ocupados de esa fecha
$stmt = $conn->prepare("SELECT TIME_FORMAT(hora, '%H:%i') AS hora FROM turnos WHERE fecha = ?");
$stmt->bind_param('s', $fecha);
$stmt->execute();
$res = $stmt->get_result();
$booked = [];
while ($r = $res->fetch_assoc()) {
$booked[] = $r['hora'];
}


$available = array_values(array_diff($horasBase, $booked));


echo json_encode([
'closed' => false,
'available' => $available,
'booked' => $booked
]);