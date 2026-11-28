<?php
include("datos_locales.php");

$id_maquina = $capacidad = $precio = $tipo = "";
$ocupado = "No";
$accion = "nuevo";
$mensaje = "";
$error = "";

if (isset($_GET['eliminar'])) {
	eliminarMaquina($_GET['eliminar']);
	$mensaje = "Máquina eliminada correctamente.";
}

if (isset($_GET['editar'])) {
	$maq = consultarMaquina($_GET['editar']);
	if ($maq != null) {
		$accion = "editar";
		$id_maquina = $maq['id_maquina'];
		$capacidad = $maq['capacidad'];
		$precio = $maq['precio'];
		$tipo = $maq['tipo'];
		$ocupado = $maq['ocupado'];
	}
}

if ($_POST) {
	$accion = $_POST['accion'];
	$id_maquina = trim($_POST['id_maquina']);
	$capacidad = trim($_POST['capacidad']);
	$precio = trim($_POST['precio']);
	$tipo = trim($_POST['tipo']);
	$ocupado = trim($_POST['ocupado']);

	if ($id_maquina == "" || $capacidad == "" || $precio == "" || $tipo == "" || $ocupado == "") {
		$error = "Complete todos los campos.";
	} else if ($accion == "nuevo" && existeMaquina($id_maquina)) {
		$error = "El ID de máquina $id_maquina ya existe.";
	} else {
		guardarMaquina($id_maquina, $capacidad, $precio, $tipo, $ocupado);
		$mensaje = ($accion == "editar") ? "Máquina actualizada." : "Máquina registrada.";
		$id_maquina = $capacidad = $precio = $tipo = "";
		$ocupado = "No";
		$accion = "nuevo";
	}
}

$listaMaquinas = listarMaquinas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta name="author" content="Angel Angamarca, Nicolas Coronel, Sebastian Prado y Martina Polo">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Gestión de Máquinas</title>
	<link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

	<nav>
		<ul>
			<li><a href="../index.html">Inicio</a></li>
			<li><a href="clientes.php">Clientes</a></li>
			<li><a href="maquinas.php" class="activo">Maquinas</a></li>
			<li><a href="ordenes.php">Ordenes</a></li>
		</ul>
	</nav>

	<div class="contenedor">
		<div class="caja">
			<h2><?php echo ($accion == "editar") ? "Editar Máquina" : "Registrar Máquina"; ?></h2>

			<?php if ($mensaje != "") echo "<p class='alerta-ok'>$mensaje</p>"; ?>
			<?php if ($error != "") echo "<p class='alerta-error'>$error</p>"; ?>

			<form id="form-maquinas" action="maquinas.php" method="post">
				<input type="hidden" name="accion" value="<?php echo $accion; ?>">

				<div class="grupo-form">
					<label for="id_maquina">Id Máquina:</label>
					<input type="text" id="id_maquina" name="id_maquina" maxlength="10" <?php if ($accion == "editar") echo "readonly"; ?> value="<?php echo htmlspecialchars($id_maquina); ?>">
					<small class="error-msj" id="error-id_maquina"></small>
				</div>

				<div class="grupo-form">
					<label for="capacidad">Capacidad (kg):</label>
					<input type="text" id="capacidad" name="capacidad" maxlength="5" value="<?php echo htmlspecialchars($capacidad); ?>">
					<small class="error-msj" id="error-capacidad"></small>
				</div>

				<div class="grupo-form">
					<label for="precio">Precio ($):</label>
					<input type="text" id="precio" name="precio" maxlength="8" value="<?php echo htmlspecialchars($precio); ?>">
					<small class="error-msj" id="error-precio"></small>
				</div>

				<div class="grupo-form">
					<label for="tipo">Tipo:</label>
					<select id="tipo" name="tipo">
						<option value="">Seleccione...</option>
						<option value="Lavadora" <?php if ($tipo == "Lavadora") echo "selected"; ?>>Lavadora</option>
						<option value="Secadora" <?php if ($tipo == "Secadora") echo "selected"; ?>>Secadora</option>
					</select>
					<small class="error-msj" id="error-tipo"></small>
				</div>

				<div class="grupo-form">
					<label for="ocupado">Ocupado:</label>
					<select id="ocupado" name="ocupado">
						<option value="No" <?php if ($ocupado == "No") echo "selected"; ?>>No (Disponible)</option>
						<option value="Si" <?php if ($ocupado == "Si") echo "selected"; ?>>Si (Ocupado)</option>
					</select>
					<small class="error-msj" id="error-ocupado"></small>
				</div>

				<input type="submit" class="btn" value="Guardar">
				<a href="maquinas.php" class="btn btn-secundario">Limpiar</a>
			</form>
		</div>

		<div class="caja">
			<h2>Lista de Máquinas</h2>
			<table>
				<thead>
					<tr>
						<th>ID Máquina</th>
						<th>Tipo</th>
						<th>Capacidad (kg)</th>
						<th>Precio Base ($)</th>
						<th>Estado</th>
						<th>Acciones</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($listaMaquinas as $m) { ?>
						<tr>
							<td><?php echo $m['id_maquina']; ?></td>
							<td><?php echo $m['tipo']; ?></td>
							<td><?php echo $m['capacidad']; ?> kg</td>
							<td>$<?php echo number_format((float)$m['precio'], 2); ?></td>
							<td>
								<?php if ($m['ocupado'] == "Si") { ?>
									<span class="badge ocupado">Ocupado</span>
								<?php } else { ?>
									<span class="badge libre">Disponible</span>
								<?php } ?>
							</td>
							<td>
								<a href="maquinas.php?editar=<?php echo $m['id_maquina']; ?>">Editar</a> |
								<a onclick="return confirm('¿Eliminar esta máquina?');" href="maquinas.php?eliminar=<?php echo $m['id_maquina']; ?>">Eliminar</a>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>

	<script src="../js/validacionmaquina.js"></script>
</body>
</html>