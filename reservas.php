<?php
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Solicitud de Reserva</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<audio id="musica" loop>
<source src="musica.mp3" type="audio/mp3">
</audio>
<header class="menu">
<div class="logo">
<img src="logo.jpeg">
<div>
<h2>JHONY TAPARA</h2>
<p>Bartender Profesional</p>
</div>
</div>
<nav>
<a href="index.html">Inicio</a>
<a href="servicios.html">Servicios</a>
<a href="galeria.html">Galería</a>
<a href="reservas.php">Solicitudes</a>
<a href="contacto.html">Contacto</a>
</nav>
</header>
<section class="container mt-5">
<h1 class="titulo">
Solicitud de Reserva
</h1>
<p class="text-center">
Complete el siguiente formulario para solicitar la evaluación de su evento.
</p>
</section>
<section class="container mt-5">
<div class="formulario">
<form action="guardar_reserva.php"
method="POST"
onsubmit="return validarFormulario();">
<div class="row">
<div class="col-md-6">
<label>
Nombre Completo
</label>
<input
type="text"
name="nombre"
class="form-control"
required>
</div>
<div class="col-md-6">
<label>
Teléfono
</label>
<input
type="text"
name="telefono"
class="form-control"
required>
</div>
</div>
<br>
<div class="row">
<div class="col-md-6">
<label>
Correo Electrónico
</label>
<input
type="email"
name="correo"
class="form-control"
required>
</div>
<div class="col-md-6">
<label>
Cantidad de Invitados
</label>
<input
type="number"
name="invitados"
class="form-control"
min="1"
required>
</div>
</div>
<br>
<div class="row">
<div class="col-md-4">
<label>
Fecha del Evento
</label>
<input
type="date"
id="fecha"
name="fecha"
class="form-control"
required>
</div>
<div class="col-md-4">
<label>
Turno
</label>
<select
name="turno"
class="form-control"
required>
<option value="">
Seleccione
</option>
<option value="Mañana">
Mañana
</option>
<option value="Tarde">
Tarde
</option>
<option value="Noche">
Noche
</option>
</select>
</div>
<div class="col-md-4">
<label>
Hora de Inicio
</label>
<input
type="time"
name="hora_inicio"
class="form-control"
required>
</div>
</div>
<br>
<label>
Tipo de Evento
</label>
<select
name="tipo_evento"
class="form-control"
required>
<option value="">
Seleccione
</option>
<option value="Cumpleaños">
Cumpleaños
</option>
<option value="Boda">
Boda
</option>
<option value="Corporativo">
Corporativo
</option>
<option value="Aniversario">
Aniversario
</option>
<option value="Otro">
Otro
</option>
</select>
<br>
<label>
Observaciones y Requerimientos Especiales
</label>
<textarea
name="observaciones"
class="form-control"
rows="6"
required
placeholder="Indique detalles adicionales del evento, duración aproximada, requerimientos especiales o cualquier información importante.">
</textarea>
<br>
<div class="alert alert-warning">
La solicitud será evaluada por nuestro equipo de acuerdo a la disponibilidad de personal y recursos.
</div>
<div class="text-center">
<button
type="submit"
class="btn btn-warning">
Enviar Solicitud
</button>
</div>
</form>
</div>
</section>
<footer>
<div class="redes">
<a href="https://www.facebook.com/jhony.luis.3" target="_blank">
<img src="iconofacebook.png">
</a>
<a href="https://www.instagram.com/jhonytapara.barman/" target="_blank">
<img src="iconoinstagran.jpg">
</a>
<a href="https://www.tiktok.com/@jhony.tapara" target="_blank">
<img src="iconotiktok.png">
</a>
<a href="https://wa.me/51993994512" target="_blank">
<img src="iconowhatsapp.png">
</a>
</div>
<br>
<p>
WhatsApp: +51 993 994 512
</p>
<p>
© 2026 Jhony Tapara Bartender
</p>
</footer>
<script>
function validarFormulario(){
let fecha = document.getElementById("fecha").value;
let hoy = new Date().toISOString().split("T")[0];
if(fecha < hoy){
alert("La fecha seleccionada no puede ser anterior al día actual.");
return false;
}
return true;
}
document.addEventListener("click", function(){
document.getElementById("musica").play();
},{once:true});
</script>
</body>
</html>

