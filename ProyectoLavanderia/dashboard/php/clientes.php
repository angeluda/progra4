<?php
include("datos_locales.php");

$cedula = $nombre = $telefono = $direccion = $email = "";
$accion = "nuevo";
$mensaje = "";
$error = "";

if (isset($_GET['eliminar'])) {
	eliminarCliente($_GET['eliminar']);
	$mensaje = "Cliente eliminado correctamente.";
}

if (isset($_GET['editar'])) {
	$cli = consultarCliente($_GET['editar']);
	if ($cli != null) {
		$accion = "editar";
		$cedula = $cli['cedula'];
		$nombre = $cli['nombre'];
		$telefono = $cli['telefono'];
		$direccion = $cli['direccion'];
		$email = $cli['email'];
	}
}

if ($_POST) {
	$accion = $_POST['accion'];
	$cedula = trim($_POST['cedula']);
	$nombre = trim($_POST['nombre']);
	$telefono = trim($_POST['telefono']);
	$direccion = trim($_POST['direccion']);
	$email = trim($_POST['email']);

	if ($cedula == "" || $nombre == "" || $telefono == "" || $direccion == "" || $email == "") {
		$error = "Todos los campos son obligatorios.";
	} else if ($accion == "nuevo" && existeCliente($cedula)) {
		$error = "Ya existe un cliente registrado con la cédula $cedula.";
	} else {
		guardarCliente($cedula, $nombre, $telefono, $direccion, $email);
		$mensaje = ($accion == "editar") ? "Cliente actualizado." : "Cliente guardado.";
		$cedula = $nombre = $telefono = $direccion = $email = "";
		$accion = "nuevo";
	}
}

$listaClientes = listarClientes();
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="author" content="Angel Angamarca, Nicolas Coronel, Sebastian Prado y Martina Polo">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Gestión de Clientes</title>
	<link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

	<nav>
		<ul>
			<li><a href="../index.html">Inicio</a></li>
			<li><a href="clientes.php" class="activo">Clientes</a></li>
			<li><a href="maquinas.php">Maquinas</a></li>
			<li><a href="ordenes.php">Ordenes</a></li>
		</ul>
	</nav>

	<div class="contenedor">
		<div class="caja">
			<h2><?php echo ($accion == "editar") ? "Editar Cliente" : "Registrar Cliente"; ?></h2>

			<?php if ($mensaje != "") echo "<p class='alerta-ok'>$mensaje</p>"; ?>
			<?php if ($error != "") echo "<p class='alerta-error'>$error</p>"; ?>

			<form id="form-clientes" action="clientes.php" method="post">
				<input type="hidden" name="accion" value="<?php echo $accion; ?>">

				<div class="grupo-form">
					<label for="nombre">Nombre completo:</label>
					<input type="text" id="nombre" name="nombre" maxlength="50" value="<?php echo htmlspecialchars($nombre); ?>">
					<small class="error-msj" id="error-nombre"></small>
				</div>

				<div class="grupo-form">
					<label for="cedula">Cédula:</label>
					<input type="text" id="cedula" name="cedula" maxlength="10" <?php if ($accion == "editar") echo "readonly"; ?> value="<?php echo htmlspecialchars($cedula); ?>">
					<small class="error-msj" id="error-cedula"></small>
				</div>

				<div class="grupo-form">
					<label for="telefono">Teléfono:</label>
					<input type="text" id="telefono" name="telefono" maxlength="10" value="<?php echo htmlspecialchars($telefono); ?>">
					<small class="error-msj" id="error-telefono"></small>
				</div>

				<div class="grupo-form">
					<label for="direccion">Dirección:</label>
					<input type="text" id="direccion" name="direccion" value="<?php echo htmlspecialchars($direccion); ?>">
					<small class="error-msj" id="error-direccion"></small>
				</div>

				<div class="grupo-form">
					<label for="correo">Correo Electrónico:</label>
					<input type="text" id="correo" name="email" maxlength="50" value="<?php echo htmlspecialchars($email); ?>">
					<small class="error-msj" id="error-correo"></small>
				</div>

				<input type="submit" class="btn" value="Guardar">
				<a href="clientes.php" class="btn btn-secundario">Limpiar</a>
			</form>
		</div>

		<div class="caja">
			<h2>Prendas / Clientes Registrados</h2>
			<p class="subtitulo-camisetas">Haz clic sobre una camiseta para darle la vuelta y ver los datos completos.</p>

			<div class="grid-camisetas">
				<?php foreach ($listaClientes as $c) { ?>
					<div class="camiseta-contenedor">
						<div class="camiseta-card" onclick="voltearCamiseta(this)">
							
							<div class="camiseta-cara camiseta-frente">
								<div class="etiqueta-ropa">
									<span>CÉDULA</span>
									<strong><?php echo htmlspecialchars($c['cedula']); ?></strong>
								</div>

								<div class="estampado-frontal">
									<span class="estampado-marca">CLIENTE</span>
									<p class="nombre-estampado"><?php echo htmlspecialchars($c['nombre']); ?></p>
								</div>

								<span class="pista-voltear">&#8635; Clic para ver datos</span>
							</div>

							<div class="camiseta-cara camiseta-reverso">
								<div class="costura-espalda"></div>

								<div class="info-espalda">
									<p><strong>Tel:</strong> <?php echo htmlspecialchars($c['telefono']); ?></p>
									<p><strong>Dir:</strong> <?php echo htmlspecialchars($c['direccion']); ?></p>
									<p><strong>Email:</strong> <?php echo htmlspecialchars($c['email']); ?></p>
								</div>

								<div class="acciones-camiseta">
									<a onclick="event.stopPropagation();" href="clientes.php?editar=<?php echo urlencode($c['cedula']); ?>">Editar</a>
									<a class="btn-elim-link" onclick="event.stopPropagation(); return confirm('¿Eliminar este cliente?');" href="clientes.php?eliminar=<?php echo urlencode($c['cedula']); ?>">Eliminar</a>
								</div>
							</div>

						</div>
					</div>
				<?php } ?>
			</div>
		</div>
	</div>
	<script src="../js/validacioncliente.js"></script>
</body>
</html>