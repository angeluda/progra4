<?php
session_start();

if (!isset($_SESSION['clientes'])) {
	$_SESSION['clientes'] = array(
		"0912345678" => array(
			"cedula" => "0912345678",
			"nombre" => "María López",
			"telefono" => "0991234567",
			"direccion" => "Av. Principal y Calle 4",
			"email" => "maria@correo.com"
		),
		"0987654321" => array(
			"cedula" => "0987654321",
			"nombre" => "Carlos Mendoza",
			"telefono" => "0987654321",
			"direccion" => "Cdla. El Recreo Mz 12",
			"email" => "carlos@correo.com"
		)
	);
}

if (!isset($_SESSION['maquinas'])) {
	$_SESSION['maquinas'] = array(
		"M01" => array(
			"id_maquina" => "M01",
			"capacidad" => "15",
			"precio" => "5.50",
			"tipo" => "Lavadora",
			"ocupado" => "No"
		),
		"M02" => array(
			"id_maquina" => "M02",
			"capacidad" => "15",
			"precio" => "4.00",
			"tipo" => "Secadora",
			"ocupado" => "No"
		)
	);
}

if (!isset($_SESSION['ordenes'])) {
	$_SESSION['ordenes'] = array(
		"ORD01" => array(
			"id_orden" => "ORD01",
			"id_cliente" => "0912345678",
			"id_maquina" => "M01",
			"id_secadora" => "",
			"cantidad" => "8",
			"estado" => "Pendiente",
			"etapa" => "por_lavar",
			"fin_tiempo" => 0
		)
	);
}

foreach ($_SESSION['ordenes'] as $k => $v) {
	if (!isset($_SESSION['ordenes'][$k]['etapa'])) {
		$_SESSION['ordenes'][$k]['etapa'] = ($v['estado'] == "Listo para entregar" || $v['estado'] == "Entregado") ? "listo" : "por_lavar";
	}
	if (!isset($_SESSION['ordenes'][$k]['id_secadora'])) {
		$_SESSION['ordenes'][$k]['id_secadora'] = "";
	}
	if (!isset($_SESSION['ordenes'][$k]['fin_tiempo'])) {
		$_SESSION['ordenes'][$k]['fin_tiempo'] = 0;
	}
}

function listarClientes() {
	return $_SESSION['clientes'];
}

function consultarCliente($cedula) {
	return isset($_SESSION['clientes'][$cedula]) ? $_SESSION['clientes'][$cedula] : null;
}

function existeCliente($cedula) {
	return isset($_SESSION['clientes'][$cedula]);
}

function guardarCliente($cedula, $nombre, $telefono, $direccion, $email) {
	$_SESSION['clientes'][$cedula] = array(
		"cedula" => $cedula,
		"nombre" => $nombre,
		"telefono" => $telefono,
		"direccion" => $direccion,
		"email" => $email
	);
}

function eliminarCliente($cedula) {
	if (isset($_SESSION['clientes'][$cedula])) {
		unset($_SESSION['clientes'][$cedula]);
	}
}

// ==================== FUNCIONES MAQUINAS ====================
function listarMaquinas() {
	return $_SESSION['maquinas'];
}

function consultarMaquina($id_maquina) {
	return isset($_SESSION['maquinas'][$id_maquina]) ? $_SESSION['maquinas'][$id_maquina] : null;
}

function existeMaquina($id_maquina) {
	return isset($_SESSION['maquinas'][$id_maquina]);
}

function guardarMaquina($id_maquina, $capacidad, $precio, $tipo, $ocupado) {
	$_SESSION['maquinas'][$id_maquina] = array(
		"id_maquina" => $id_maquina,
		"capacidad" => $capacidad,
		"precio" => $precio,
		"tipo" => $tipo,
		"ocupado" => $ocupado
	);
}

function eliminarMaquina($id_maquina) {
	if (isset($_SESSION['maquinas'][$id_maquina])) {
		unset($_SESSION['maquinas'][$id_maquina]);
	}
}

// ==================== FUNCIONES ORDENES ====================
function listarOrdenes() {
	return $_SESSION['ordenes'];
}

function consultarOrden($id_orden) {
	return isset($_SESSION['ordenes'][$id_orden]) ? $_SESSION['ordenes'][$id_orden] : null;
}

function existeOrden($id_orden) {
	return isset($_SESSION['ordenes'][$id_orden]);
}

function guardarOrden($id_orden, $id_cliente, $id_maquina, $cantidad, $estado) {
	$etapa = "por_lavar";
	$fin_tiempo = 0;
	$id_secadora = "";

	if (isset($_SESSION['ordenes'][$id_orden])) {
		$etapa = isset($_SESSION['ordenes'][$id_orden]['etapa']) ? $_SESSION['ordenes'][$id_orden]['etapa'] : "por_lavar";
		$fin_tiempo = isset($_SESSION['ordenes'][$id_orden]['fin_tiempo']) ? $_SESSION['ordenes'][$id_orden]['fin_tiempo'] : 0;
		$id_secadora = isset($_SESSION['ordenes'][$id_orden]['id_secadora']) ? $_SESSION['ordenes'][$id_orden]['id_secadora'] : "";
	}

	if ($estado == "Listo para entregar" || $estado == "Entregado") {
		$etapa = "listo";
		$fin_tiempo = 0;
	}

	$_SESSION['ordenes'][$id_orden] = array(
		"id_orden" => $id_orden,
		"id_cliente" => $id_cliente,
		"id_maquina" => $id_maquina,
		"id_secadora" => $id_secadora,
		"cantidad" => $cantidad,
		"estado" => $estado,
		"etapa" => $etapa,
		"fin_tiempo" => $fin_tiempo
	);
}

function iniciarCicloMaquina($id_orden, $id_maquina, $tipo_ciclo) {
	if (!isset($_SESSION['ordenes'][$id_orden]) || !isset($_SESSION['maquinas'][$id_maquina])) {
		return false;
	}

	$_SESSION['maquinas'][$id_maquina]['ocupado'] = "Si";
	$_SESSION['ordenes'][$id_orden]['estado'] = "En proceso";
	$_SESSION['ordenes'][$id_orden]['fin_tiempo'] = time() + 30;

	if ($tipo_ciclo == "lavar") {
		$_SESSION['ordenes'][$id_orden]['etapa'] = "lavando";
	} else if ($tipo_ciclo == "secar") {
		$_SESSION['ordenes'][$id_orden]['id_secadora'] = $id_maquina;
		$_SESSION['ordenes'][$id_orden]['etapa'] = "secando";
	}
	return true;
}

function marcarCicloTerminado($id_orden) {
	if (!isset($_SESSION['ordenes'][$id_orden])) {
		return false;
	}
	$etapa = isset($_SESSION['ordenes'][$id_orden]['etapa']) ? $_SESSION['ordenes'][$id_orden]['etapa'] : "";
	if ($etapa == "lavando") {
		$_SESSION['ordenes'][$id_orden]['etapa'] = "lavado_terminado";
	} else if ($etapa == "secando") {
		$_SESSION['ordenes'][$id_orden]['etapa'] = "secado_terminado";
	}
	$_SESSION['ordenes'][$id_orden]['fin_tiempo'] = 0;
	return true;
}

function descargarMaquina($id_orden) {
	if (!isset($_SESSION['ordenes'][$id_orden])) {
		return false;
	}

	$ord = $_SESSION['ordenes'][$id_orden];
	$etapa = isset($ord['etapa']) ? $ord['etapa'] : "";

	if ($etapa == "lavado_terminado" || $etapa == "lavando") {
		$id_maq = $ord['id_maquina'];
		if (isset($_SESSION['maquinas'][$id_maq])) {
			$_SESSION['maquinas'][$id_maq]['ocupado'] = "No";
		}
		$_SESSION['ordenes'][$id_orden]['etapa'] = "por_secar";
		$_SESSION['ordenes'][$id_orden]['fin_tiempo'] = 0;
	} else if ($etapa == "secado_terminado" || $etapa == "secando") {
		$id_sec = isset($ord['id_secadora']) ? $ord['id_secadora'] : "";
		if ($id_sec != "" && isset($_SESSION['maquinas'][$id_sec])) {
			$_SESSION['maquinas'][$id_sec]['ocupado'] = "No";
		}
		$_SESSION['ordenes'][$id_orden]['etapa'] = "listo";
		$_SESSION['ordenes'][$id_orden]['estado'] = "Listo para entregar";
		$_SESSION['ordenes'][$id_orden]['fin_tiempo'] = 0;
	}
	return true;
}

function eliminarOrden($id_orden) {
	if (isset($_SESSION['ordenes'][$id_orden])) {
		$ord = $_SESSION['ordenes'][$id_orden];
		if (isset($_SESSION['maquinas'][$ord['id_maquina']])) {
			$_SESSION['maquinas'][$ord['id_maquina']]['ocupado'] = "No";
		}
		$id_sec = isset($ord['id_secadora']) ? $ord['id_secadora'] : "";
		if ($id_sec != "" && isset($_SESSION['maquinas'][$id_sec])) {
			$_SESSION['maquinas'][$id_sec]['ocupado'] = "No";
		}
		unset($_SESSION['ordenes'][$id_orden]);
	}
}
?>