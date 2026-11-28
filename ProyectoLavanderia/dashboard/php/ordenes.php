<?php
include("datos_locales.php");

if (isset($_GET['accion_ajax'])) {
	header('Content-Type: application/json');
	$act = $_GET['accion_ajax'];
	$id_ord = isset($_GET['id_orden']) ? $_GET['id_orden'] : "";
	$id_maq = isset($_GET['id_maquina']) ? $_GET['id_maquina'] : "";

	if ($act == "cargar_lavadora") {
		$ord = consultarOrden($id_ord);
		$maq = consultarMaquina($id_maq);
		if (!$ord || !$maq) {
			echo json_encode(array("ok" => false, "msg" => "Orden o máquina no encontrada."));
		} else if ($ord['id_maquina'] != $id_maq) {
			echo json_encode(array("ok" => false, "msg" => "Esta canasta está asignada a la máquina " . $ord['id_maquina'] . ", no a " . $id_maq . "."));
		} else if ($maq['ocupado'] == "Si") {
			echo json_encode(array("ok" => false, "msg" => "La máquina $id_maq está ocupada."));
		} else {
			iniciarCicloMaquina($id_ord, $id_maq, "lavar");
			echo json_encode(array("ok" => true));
		}
	} else if ($act == "cargar_secadora") {
		$ord = consultarOrden($id_ord);
		$maq = consultarMaquina($id_maq);
		if (!$ord || !$maq) {
			echo json_encode(array("ok" => false, "msg" => "Orden o secadora no encontrada."));
		} else if (strtolower($maq['tipo']) != "secadora") {
			echo json_encode(array("ok" => false, "msg" => "Debes arrastrar la ropa lavada a una Secadora."));
		} else if ($maq['ocupado'] == "Si") {
			echo json_encode(array("ok" => false, "msg" => "La secadora $id_maq está ocupada."));
		} else {
			iniciarCicloMaquina($id_ord, $id_maq, "secar");
			echo json_encode(array("ok" => true));
		}
	} else if ($act == "terminar_ciclo") {
		marcarCicloTerminado($id_ord);
		echo json_encode(array("ok" => true));
	} else if ($act == "sacar_ropa") {
		descargarMaquina($id_ord);
		echo json_encode(array("ok" => true));
	}
	exit();
}

$id_orden = $id_cliente = $id_maquina = $cantidad = "";
$estado = "Pendiente";
$accion = "nuevo";
$mensaje = "";
$error = "";

if (isset($_GET['eliminar'])) {
	eliminarOrden($_GET['eliminar']);
	$mensaje = "Orden eliminada y máquina liberada.";
}

if (isset($_GET['editar'])) {
	$ord = consultarOrden($_GET['editar']);
	if ($ord != null) {
		$accion = "editar";
		$id_orden = $ord['id_orden'];
		$id_cliente = $ord['id_cliente'];
		$id_maquina = $ord['id_maquina'];
		$cantidad = $ord['cantidad'];
		$estado = $ord['estado'];
	}
}

if ($_POST) {
	$accion = $_POST['accion'];
	$id_orden = trim($_POST['id_orden']);
	$id_cliente = trim($_POST['id_cliente']);
	$id_maquina = trim($_POST['id_maquina']);
	$cantidad = trim($_POST['cantidad']);
	$estado = trim($_POST['estado']);

	$maqSeleccionada = consultarMaquina($id_maquina);

	if ($id_orden == "" || $id_cliente == "" || $id_maquina == "" || $cantidad == "" || $estado == "") {
		$error = "Complete todos los campos.";
	} else if ($accion == "nuevo" && existeOrden($id_orden)) {
		$error = "El ID de orden $id_orden ya existe.";
	} else if ($accion == "nuevo" && $maqSeleccionada != null && strtolower($maqSeleccionada['tipo']) != "lavadora") {
		$error = "Para iniciar una orden debes asignar primero una Lavadora.";
	} else if ($maqSeleccionada != null && (float)$cantidad > (float)$maqSeleccionada['capacidad']) {
		$error = "La cantidad ($cantidad kg) supera la capacidad de la máquina ({$maqSeleccionada['capacidad']} kg).";
	} else {
		guardarOrden($id_orden, $id_cliente, $id_maquina, $cantidad, $estado);
		$mensaje = ($accion == "editar") ? "Orden actualizada." : "Orden creada. Arrastra su canasta a la máquina $id_maquina.";
		$id_orden = $id_cliente = $id_maquina = $cantidad = "";
		$estado = "Pendiente";
		$accion = "nuevo";
	}
}

$listaOrdenes = listarOrdenes();
$listaClientes = listarClientes();
$listaMaquinas = listarMaquinas();
$ahora = time();
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta name="author" content="Angel Angamarca, Nicolas Coronel, Sebastian Prado y Martina Polo">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Gestión de Órdenes</title>
	<link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

	<nav>
		<ul>
			<li><a href="../index.html">Inicio</a></li>
			<li><a href="clientes.php">Clientes</a></li>
			<li><a href="maquinas.php">Maquinas</a></li>
			<li><a href="ordenes.php" class="activo">Ordenes</a></li>
		</ul>
	</nav>

	<div class="contenedor">

		<div class="caja zona-interactiva">
			<div class="cabecera-zona">
				<div>
					<h2>Área de Lavado y Secado</h2>
					<p class="subtitulo-zona">Arrastra las canastas con ropa hacia su lavadora asignada y luego a una secadora disponible.</p>
				</div>
				<button type="button" class="btn btn-notif" onclick="activarNotificaciones()">
					&#128276; Activar Notificaciones
				</button>
			</div>

			<h3 class="titulo-seccion-mini">Canastas en Espera (Arrástralas a una máquina)</h3>
			<div class="fila-canastas" id="contenedor-canastas">
				<?php
				$hayCanastas = false;
				foreach ($listaOrdenes as $o) {
					$etapaOrd = isset($o['etapa']) ? $o['etapa'] : "por_lavar";
					if ($etapaOrd == "por_lavar" || $etapaOrd == "por_secar") {
						$hayCanastas = true;
						$cli = consultarCliente($o['id_cliente']);
						$nomCli = ($cli != null) ? $cli['nombre'] : $o['id_cliente'];
						$esPorSecar = ($etapaOrd == "por_secar");
				?>
					<div class="canasta-card <?php echo $esPorSecar ? 'canasta-lavada' : ''; ?>"
						 draggable="true"
						 ondragstart="iniciarArrastre(event)"
						 data-orden="<?php echo $o['id_orden']; ?>"
						 data-etapa="<?php echo $etapaOrd; ?>"
						 data-maquina-asignada="<?php echo $o['id_maquina']; ?>">

						<div class="ropa-pila">
							<span class="prenda p1"></span>
							<span class="prenda p2"></span>
							<span class="prenda p3"></span>
						</div>
						<div class="cesta-base">
							<strong><?php echo $o['id_orden']; ?></strong>
							<span><?php echo htmlspecialchars($nomCli); ?> (<?php echo $o['cantidad']; ?> kg)</span>
							<?php if (!$esPorSecar) { ?>
								<small class="destino-tag">Ir a Lavadora: <b><?php echo $o['id_maquina']; ?></b></small>
							<?php } else { ?>
								<small class="destino-tag listo-secar">Lavada &rarr; Arrastrar a Secadora</small>
							<?php } ?>
						</div>
					</div>
				<?php
					}
				}
				if (!$hayCanastas) {
					echo "<p class='texto-vacio'>No hay canastas esperando carga en este momento.</p>";
				}
				?>
			</div>

			<h3 class="titulo-seccion-mini">Máquinas de la Lavandería</h3>
			<div class="grid-maquinas-visual">
				<?php foreach ($listaMaquinas as $m) {
				$ordenActiva = null;
				foreach ($listaOrdenes as $o) {
					$etapaOrd = isset($o['etapa']) ? $o['etapa'] : "";
					$idSecOrd = isset($o['id_secadora']) ? $o['id_secadora'] : "";

					if (($etapaOrd == "lavando" || $etapaOrd == "lavado_terminado") && $o['id_maquina'] == $m['id_maquina']) {
						$ordenActiva = $o;
						break;
					}
					if (($etapaOrd == "secando" || $etapaOrd == "secado_terminado") && $idSecOrd == $m['id_maquina']) {
						$ordenActiva = $o;
						break;
					}
				}

					$esSecadora = (strtolower($m['tipo']) == "secadora");
					$segRestantes = 0;
					$terminada = false;

					if ($ordenActiva != null) {
						if ($ordenActiva['etapa'] == "lavado_terminado" || $ordenActiva['etapa'] == "secado_terminado") {
							$terminada = true;
							$segRestantes = 0;
						} else {
							$segRestantes = max(0, $ordenActiva['fin_tiempo'] - $ahora);
							if ($segRestantes == 0) {
								$terminada = true;
							}
						}
					}
				?>
					<div class="maquina-box <?php echo $esSecadora ? 'tipo-secadora' : 'tipo-lavadora'; ?> <?php echo ($m['ocupado'] == 'Si') ? 'maquina-ocupada' : ''; ?>"
						 ondragover="permitirSoltar(event)"
						 ondragleave="salirZonaSoltar(event)"
						 ondrop="soltarEnMaquina(event, '<?php echo $m['id_maquina']; ?>', '<?php echo $m['tipo']; ?>')">

						<div class="maq-panel-sup">
							<span class="maq-id"><?php echo $m['id_maquina']; ?> - <?php echo $m['tipo']; ?></span>
							<span class="maq-display" id="timer-<?php echo $m['id_maquina']; ?>">
								<?php
								if ($ordenActiva != null) {
									echo $terminada ? "00:00" : sprintf("00:%02d", $segRestantes);
								} else {
									echo "LIBRE";
								}
								?>
							</span>
						</div>

						<?php if ($ordenActiva != null) { ?>
							<div class="banner-maquina <?php echo $terminada ? 'banner-ding' : ''; ?>" id="banner-<?php echo $m['id_maquina']; ?>">
								<?php if ($terminada) { ?>
									&#128276; ¡Ding! <?php echo $esSecadora ? "Secado listo" : "Lavado listo"; ?> - Saca la ropa
								<?php } else { ?>
									<?php echo $esSecadora ? "Secando" : "Lavando"; ?> orden <b><?php echo $ordenActiva['id_orden']; ?></b>...
								<?php } ?>
							</div>
						<?php } else { ?>
							<div class="banner-maquina banner-libre">
								Capacidad: <?php echo $m['capacidad']; ?> kg | Suelta canasta aquí
							</div>
						<?php } ?>

						<div class="maq-tambor <?php echo ($ordenActiva != null && !$terminada) ? 'girando' : ''; ?>" id="tambor-<?php echo $m['id_maquina']; ?>">
							<?php if ($ordenActiva != null) { ?>
								<div class="ropa-dentro">
									<span class="bolita-ropa r1"></span>
									<span class="bolita-ropa r2"></span>
									<span class="bolita-ropa r3"></span>
								</div>
							<?php } else { ?>
								<span class="texto-tambor">Vacía</span>
							<?php } ?>
						</div>

						<div class="maq-pie">
							<?php if ($ordenActiva != null) { ?>
								<button type="button"
										class="btn <?php echo $terminada ? 'btn-sacar-listo' : 'btn-secundario'; ?>"
										id="btn-sacar-<?php echo $m['id_maquina']; ?>"
										onclick="sacarRopaDeMaquina('<?php echo $ordenActiva['id_orden']; ?>')">
									Sacar ropa (<?php echo $ordenActiva['id_orden']; ?>)
								</button>

								<span class="datos-ciclo"
									  data-maquina="<?php echo $m['id_maquina']; ?>"
									  data-orden="<?php echo $ordenActiva['id_orden']; ?>"
									  data-tipo="<?php echo $m['tipo']; ?>"
									  data-segundos="<?php echo $segRestantes; ?>"
									  data-terminada="<?php echo $terminada ? '1' : '0'; ?>">
								</span>
							<?php } else { ?>
								<span class="badge libre">Disponible</span>
							<?php } ?>
						</div>
					</div>
				<?php } ?>
			</div>
		</div>

		<div class="caja">
			<h2><?php echo ($accion == "editar") ? "Editar Orden" : "Nueva Orden de Lavado"; ?></h2>

			<?php if ($mensaje != "") echo "<p class='alerta-ok'>$mensaje</p>"; ?>
			<?php if ($error != "") echo "<p class='alerta-error'>$error</p>"; ?>

			<form id="form-ordenes" action="ordenes.php" method="post">
				<input type="hidden" name="accion" value="<?php echo $accion; ?>">

				<div class="grupo-form">
					<label for="id_orden">Id Orden:</label>
					<input type="text" id="id_orden" name="id_orden" maxlength="10" <?php if ($accion == "editar") echo "readonly"; ?> value="<?php echo htmlspecialchars($id_orden); ?>">
					<small class="error-msj" id="error-id_orden"></small>
				</div>

				<div class="grupo-form">
					<label for="id_cliente">Cliente:</label>
					<select id="id_cliente" name="id_cliente">
						<option value="">Seleccione cliente...</option>
						<?php foreach ($listaClientes as $c) { ?>
							<option value="<?php echo $c['cedula']; ?>" <?php if ($id_cliente == $c['cedula']) echo "selected"; ?>>
								<?php echo $c['cedula'] . " - " . $c['nombre']; ?>
							</option>
						<?php } ?>
					</select>
					<small class="error-msj" id="error-id_cliente"></small>
				</div>

				<div class="grupo-form">
					<label for="id_maquina">Lavadora Asignada:</label>
					<select id="id_maquina" name="id_maquina">
						<option value="">Seleccione lavadora...</option>
						<?php foreach ($listaMaquinas as $m) {
							if (strtolower($m['tipo']) == "lavadora") { ?>
							<option value="<?php echo $m['id_maquina']; ?>" <?php if ($id_maquina == $m['id_maquina']) echo "selected"; ?>>
								<?php echo $m['id_maquina'] . " - " . $m['tipo'] . " (" . $m['capacidad'] . "kg - $" . $m['precio'] . ")"; ?>
							</option>
						<?php } } ?>
					</select>
					<small class="error-msj" id="error-id_maquina"></small>
				</div>

				<div class="grupo-form">
					<label for="cantidad">Cantidad (kg):</label>
					<input type="text" id="cantidad" name="cantidad" maxlength="5" value="<?php echo htmlspecialchars($cantidad); ?>">
					<small class="error-msj" id="error-cantidad"></small>
				</div>

				<div class="grupo-form">
					<label for="estado">Estado:</label>
					<select id="estado" name="estado">
						<option value="Pendiente" <?php if ($estado == "Pendiente") echo "selected"; ?>>Pendiente</option>
						<option value="En proceso" <?php if ($estado == "En proceso") echo "selected"; ?>>En proceso</option>
						<option value="Listo para entregar" <?php if ($estado == "Listo para entregar") echo "selected"; ?>>Listo para entregar</option>
						<option value="Entregado" <?php if ($estado == "Entregado") echo "selected"; ?>>Entregado</option>
					</select>
					<small class="error-msj" id="error-estado"></small>
				</div>

				<input type="submit" class="btn" value="Guardar">
				<a href="ordenes.php" class="btn btn-secundario">Limpiar</a>
			</form>
		</div>

		<div class="caja">
			<h2>Órdenes Registradas</h2>
			<table>
				<thead>
					<tr>
						<th>ID Orden</th>
						<th>Cliente</th>
						<th>Lavadora</th>
						<th>Secadora</th>
						<th>Cantidad</th>
						<th>Total</th>
						<th>Estado</th>
						<th>Acciones</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($listaOrdenes as $o) {
						$cli = consultarCliente($o['id_cliente']);
						$maq = consultarMaquina($o['id_maquina']);
						$idSecOrd = isset($o['id_secadora']) ? $o['id_secadora'] : "";
						$sec = ($idSecOrd != "") ? consultarMaquina($idSecOrd) : null;
						$nombreCli = ($cli != null) ? $cli['nombre'] : $o['id_cliente'];

						$total = 0;
						if ($maq != null) $total += (float)$maq['precio'];
						if ($sec != null) $total += (float)$sec['precio'];
					?>
						<tr>
							<td><?php echo $o['id_orden']; ?></td>
							<td><?php echo $nombreCli; ?></td>
							<td><?php echo $o['id_maquina']; ?></td>
							<td><?php echo ($idSecOrd != "") ? $idSecOrd : "-"; ?></td>
							<td><?php echo $o['cantidad']; ?> kg</td>
							<td>$<?php echo number_format($total, 2); ?></td>
							<td>
								<?php if ($o['estado'] == "Listo para entregar") { ?>
									<span class="badge libre"><?php echo $o['estado']; ?></span>
								<?php } else { ?>
									<span class="badge proceso"><?php echo $o['estado']; ?></span>
								<?php } ?>
							</td>
							<td>
								<a href="ordenes.php?editar=<?php echo $o['id_orden']; ?>">Editar</a> |
								<a onclick="return confirm('¿Eliminar esta orden?');" href="ordenes.php?eliminar=<?php echo $o['id_orden']; ?>">Eliminar</a>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>

	<script src="../js/validacionorden.js"></script>
</body>
</html>