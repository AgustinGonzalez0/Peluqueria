<?php require __DIR__ . '/db.php'; ?>
</head>
<body>
<header class="container">
<h1>💈 Peluquería — Turnos Online</h1>
</header>


<main class="container">
<section class="card">
<h2>Reservá tu turno</h2>
<form class="form" action="reservar.php" method="POST" id="form-turno">
<label>
<span>Nombre</span>
<input type="text" name="nombre" required maxlength="100" />
</label>
<label>
<span>Teléfono</span>
<input type="tel" name="telefono" required maxlength="30" placeholder="11 5555 5555" />
</label>
<label>
<span>Servicio</span>
<select name="servicio" required>
<option value="Corte de pelo">Corte de pelo</option>
<option value="Coloración">Coloración</option>
<option value="Peinado">Peinado</option>
</select>
</label>
<div class="grid">
<label>
<span>Fecha</span>
<input type="date" name="fecha" id="fecha" required />
</label>
<label>
<span>Hora</span>
<select name="hora" id="hora" required>
<option value="" disabled selected>Elegí una fecha primero</option>
</select>
</label>
</div>
<button type="submit">Reservar</button>
<p class="help">* Horario de atención: 09:00–18:00. Domingos cerrado.</p>
</form>
</section>


<section class="card">
<h2>Próximos turnos ocupados</h2>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Fecha</th>
<th>Hora</th>
<th>Cliente</th>
<th>Servicio</th>
</tr>
</thead>
<tbody>
<?php
$hoy = date('Y-m-d');
$stmt = $conn->prepare("SELECT fecha, TIME_FORMAT(hora, '%H:%i') AS hora, nombre, servicio FROM turnos WHERE fecha >= ? ORDER BY fecha, hora LIMIT 50");
$stmt->bind_param('s', $hoy);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
echo '<tr><td colspan="4" style="text-align:center">No hay turnos ocupados próximos.</td></tr>';
} else {
while ($t = $res->fetch_assoc()) {
$f = htmlspecialchars($t['fecha']);
$h = htmlspecialchars($t['hora']);
$n = htmlspecialchars($t['nombre']);
$s = htmlspecialchars($t['servicio']);
echo "<tr><td>{$f}</td><td>{$h}</td><td>{$n}</td><td>{$s}</td></tr>";
}
}
?>
</tbody>
</table>
</div>
</section>
</main>


<footer class="container">
<p>© <?php echo date('Y'); ?> Peluquería. Hecho con ❤</p>
</footer>
</body>
</html>