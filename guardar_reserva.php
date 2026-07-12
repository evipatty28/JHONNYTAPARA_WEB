<?php
include("conexion.php");
$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$correo = $_POST['correo'];
$fecha = $_POST['fecha'];
$turno = $_POST['turno'];
$hora_inicio = $_POST['hora_inicio'];
$invitados = $_POST['invitados'];
$tipo_evento = $_POST['tipo_evento'];
$observaciones = $_POST['observaciones'];
$sql = "
INSERT INTO solicitudes_reserva(
nombre,
telefono,
correo,
fecha_evento,
turno,
hora_inicio,
cantidad_invitados,
tipo_evento,
observaciones
)
VALUES(
'$nombre',
'$telefono',
'$correo',
'$fecha',
'$turno',
'$hora_inicio',
'$invitados',
'$tipo_evento',
'$observaciones'
)
";
$resultado = pg_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="estilos.css">
<title>Solicitud Registrada</title>
</head>
<body>
<div class="container mt-5 text-center">
<h2>
Solicitud enviada correctamente
</h2>
<br>
<p>
Su solicitud ha sido registrada y será evaluada por nuestro equipo.
</p>
<br>
<a href="index.html">
<button>
Volver al Inicio
</button>
</a>
</div>
</body>
</html>
