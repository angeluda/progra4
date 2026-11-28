function mostrarError(input, iderror, mensaje){
	let elemento = document.getElementById(iderror);

	if(elemento){
		elemento.textContent = mensaje;
	}

	if(input){
		input.classList.add("error-input");
	}
}

function limpiarError(input, iderror){
	let elemento = document.getElementById(iderror);

	if(elemento){
		elemento.textContent = "";
	}

	if(input){
		input.classList.remove("error-input");
	}
}

let idOrden = document.getElementById("id_orden");
let idCliente = document.getElementById("id_cliente");
let idMaquinat = document.getElementById("id_maquina");
let cantidad = document.getElementById("cantidad");
let estado = document.getElementById("estado");
let formorden = document.getElementById("form-ordenes");

function validarIdOrden(){
	let valor = idOrden.value.trim();
	if(valor === ""){
		mostrarError(idOrden, "error-id_orden", "El ID de orden es obligatorio");
		return false;
	}
	limpiarError(idOrden, "error-id_orden");
	return true;
}

function validarIdCliente(){
	let valor = idCliente.value.trim();
	if(valor === ""){
		mostrarError(idCliente, "error-id_cliente", "El ID de cliente es obligatorio");
		return false;
	}
	limpiarError(idCliente, "error-id_cliente");
	return true;
}

function validarIdMaquinaOrden(){
	let valor = idMaquinat.value.trim();
	if(valor === ""){
		mostrarError(idMaquinat, "error-id_maquina", "El ID de máquina es obligatorio");
		return false;
	}
	limpiarError(idMaquinat, "error-id_maquina");
	return true;
}

function validarCantidad(){
	let valor = cantidad.value.trim();
	let regex = /^\d+(\.\d+)?$/;

	if(valor === ""){
		mostrarError(cantidad, "error-cantidad", "La cantidad es obligatoria");
		return false;
	}
	if(!regex.test(valor) || parseFloat(valor) <= 0){
		mostrarError(cantidad, "error-cantidad", "Ingrese un valor numérico válido mayor a 0");
		return false;
	}
	limpiarError(cantidad, "error-cantidad");
	return true;
}

function validarEstado(){
	let valor = estado.value.trim();
	let regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;

	if(valor === ""){
		mostrarError(estado, "error-estado", "El estado es obligatorio");
		return false;
	}
	if(!regex.test(valor)){
		mostrarError(estado, "error-estado", "El estado solo debe contener letras");
		return false;
	}
	limpiarError(estado, "error-estado");
	return true;
}

idOrden.addEventListener("input", validarIdOrden);
idCliente.addEventListener("input", validarIdCliente);
idMaquinat.addEventListener("input", validarIdMaquinaOrden);
cantidad.addEventListener("input", validarCantidad);
estado.addEventListener("input", validarEstado);

formorden.addEventListener("submit", (e) => {
	let v1 = validarIdOrden();
	let v2 = validarIdCliente();
	let v3 = validarIdMaquinaOrden();
	let v4 = validarCantidad();
	let v5 = validarEstado();

	if(!v1 || !v2 || !v3 || !v4 || !v5){
		e.preventDefault();
	}
});

function mostrarError(input, iderror, mensaje){
	let elemento = document.getElementById(iderror);
	if(elemento){
		elemento.textContent = mensaje;
	}
	if(input){
		input.classList.add("error-input");
	}
}

function limpiarError(input, iderror){
	let elemento = document.getElementById(iderror);
	if(elemento){
		elemento.textContent = "";
	}
	if(input){
		input.classList.remove("error-input");
	}
}

function validarIdOrden(){
	let valor = idOrden.value.trim();
	if(valor === ""){
		mostrarError(idOrden, "error-id_orden", "El ID de orden es obligatorio");
		return false;
	}
	limpiarError(idOrden, "error-id_orden");
	return true;
}

function validarIdCliente(){
	let valor = idCliente.value.trim();
	if(valor === ""){
		mostrarError(idCliente, "error-id_cliente", "Seleccione un cliente");
		return false;
	}
	limpiarError(idCliente, "error-id_cliente");
	return true;
}

function validarIdMaquinaOrden(){
	let valor = idMaquinat.value.trim();
	if(valor === ""){
		mostrarError(idMaquinat, "error-id_maquina", "Seleccione una lavadora");
		return false;
	}
	limpiarError(idMaquinat, "error-id_maquina");
	return true;
}

function validarCantidad(){
	let valor = cantidad.value.trim();
	let regex = /^\d+(\.\d+)?$/;

	if(valor === ""){
		mostrarError(cantidad, "error-cantidad", "La cantidad es obligatoria");
		return false;
	}
	if(!regex.test(valor) || parseFloat(valor) <= 0){
		mostrarError(cantidad, "error-cantidad", "Ingrese un valor numérico válido mayor a 0");
		return false;
	}
	limpiarError(cantidad, "error-cantidad");
	return true;
}

function validarEstado(){
	let valor = estado.value.trim();
	if(valor === ""){
		mostrarError(estado, "error-estado", "El estado es obligatorio");
		return false;
	}
	limpiarError(estado, "error-estado");
	return true;
}

idOrden.addEventListener("input", validarIdOrden);
idCliente.addEventListener("change", validarIdCliente);
idMaquinat.addEventListener("change", validarIdMaquinaOrden);
cantidad.addEventListener("input", validarCantidad);
estado.addEventListener("change", validarEstado);

formorden.addEventListener("submit", function(e){
	let v1 = validarIdOrden();
	let v2 = validarIdCliente();
	let v3 = validarIdMaquinaOrden();
	let v4 = validarCantidad();
	let v5 = validarEstado();

	if(!v1 || !v2 || !v3 || !v4 || !v5){
		e.preventDefault();
	}
});

function activarNotificaciones() {
	if (!("Notification" in window)) {
		alert("Este navegador no soporta notificaciones de escritorio.");
		return;
	}

	if (Notification.permission === "granted") {
		new Notification("Lavandería", {
			body: "Las notificaciones del ordenador ya están activadas."
		});
	} else if (Notification.permission !== "denied") {
		Notification.requestPermission().then(function(permiso) {
			if (permiso === "granted") {
				new Notification("Lavandería", {
					body: "¡Notificaciones activadas! Te avisaremos cuando terminen las máquinas."
				});
			}
		});
	} else {
		alert("Tienes bloqueadas las notificaciones en el navegador. Actívalas en el candado junto a la URL.");
	}
}

function enviarNotificacionCiclo(titulo, mensaje) {
	reproducirDing();

	if ("Notification" in window && Notification.permission === "granted") {
		new Notification(titulo, {
			body: mensaje
		});
	}
}

function reproducirDing() {
	try {
		let ctx = new (window.AudioContext || window.webkitAudioContext)();
		let osc = ctx.createOscillator();
		let gain = ctx.createGain();
		osc.type = "sine";
		osc.frequency.setValueAtTime(880, ctx.currentTime); // Nota La5 (Ding!)
		gain.gain.setValueAtTime(0.2, ctx.currentTime);
		gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.8);
		osc.connect(gain);
		gain.connect(ctx.destination);
		osc.start();
		osc.stop(ctx.currentTime + 0.8);
	} catch (e) {

	}
}

function iniciarArrastre(ev) {
	let card = ev.currentTarget;
	let datos = {
		id_orden: card.getAttribute("data-orden"),
		etapa: card.getAttribute("data-etapa"),
		maquina_asignada: card.getAttribute("data-maquina-asignada")
	};
	ev.dataTransfer.setData("text/plain", JSON.stringify(datos));
}

function permitirSoltar(ev) {
	ev.preventDefault();
	ev.currentTarget.classList.add("maquina-hover");
}

function salirZonaSoltar(ev) {
	ev.currentTarget.classList.remove("maquina-hover");
}

function soltarEnMaquina(ev, idMaquinaDestino, tipoMaquinaDestino) {
	ev.preventDefault();
	ev.currentTarget.classList.remove("maquina-hover");

	// Solicitar permiso de notificación al interactuar si aún no se ha pedido
	if ("Notification" in window && Notification.permission === "default") {
		Notification.requestPermission();
	}

	let texto = ev.dataTransfer.getData("text/plain");
	if (!texto) return;

	let datos = JSON.parse(texto);
	let accionAjax = "";

	if (datos.etapa === "por_lavar") {
		if (datos.maquina_asignada !== idMaquinaDestino) {
			alert("Esta canasta pertenece a la máquina " + datos.maquina_asignada + ", no a " + idMaquinaDestino + ".");
			return;
		}
		accionAjax = "cargar_lavadora";
	} else if (datos.etapa === "por_secar") {
		if (tipoMaquinaDestino.toLowerCase() !== "secadora") {
			alert("Esta ropa ya está lavada. Arrástrala a una Secadora disponible.");
			return;
		}
		accionAjax = "cargar_secadora";
	}

	fetch("ordenes.php?accion_ajax=" + accionAjax + "&id_orden=" + encodeURIComponent(datos.id_orden) + "&id_maquina=" + encodeURIComponent(idMaquinaDestino))
		.then(function(res) { return res.json(); })
		.then(function(respuesta) {
			if (respuesta.ok) {
				window.location.href = "ordenes.php";
			} else {
				alert(respuesta.msg);
			}
		});
}

function sacarRopaDeMaquina(idOrdenSacar) {
	fetch("ordenes.php?accion_ajax=sacar_ropa&id_orden=" + encodeURIComponent(idOrdenSacar))
		.then(function(res) { return res.json(); })
		.then(function(respuesta) {
			if (respuesta.ok) {
				window.location.href = "ordenes.php";
			}
		});
}

function iniciarContadoresMaquinas() {
	let ciclos = document.querySelectorAll(".datos-ciclo");

	ciclos.forEach(function(item) {
		let idMaq = item.getAttribute("data-maquina");
		let idOrd = item.getAttribute("data-orden");
		let tipo = item.getAttribute("data-tipo");
		let segundos = parseInt(item.getAttribute("data-segundos"), 10);
		let terminada = item.getAttribute("data-terminada") === "1";

		if (terminada) {
			return;
		}

		let intervalo = setInterval(function() {
			segundos--;

			let display = document.getElementById("timer-" + idMaq);
			if (display) {
				let segTexto = segundos < 10 ? "0" + segundos : segundos;
				display.textContent = "00:" + segTexto;
			}

			if (segundos <= 0) {
				clearInterval(intervalo);

				// Actualizar interfaz de la máquina al terminar
				let tambor = document.getElementById("tambor-" + idMaq);
				if (tambor) {
					tambor.classList.remove("girando");
				}

				let banner = document.getElementById("banner-" + idMaq);
				if (banner) {
					banner.classList.add("banner-ding");
					banner.innerHTML = "&#128276; ¡Ding! " + (tipo.toLowerCase() === "secadora" ? "Secado listo" : "Lavado listo") + " - Saca la ropa";
				}

				let btnSacar = document.getElementById("btn-sacar-" + idMaq);
				if (btnSacar) {
					btnSacar.classList.remove("btn-secundario");
					btnSacar.classList.add("btn-sacar-listo");
				}

				fetch("ordenes.php?accion_ajax=terminar_ciclo&id_orden=" + encodeURIComponent(idOrd));

				if (tipo.toLowerCase() === "secadora") {
					enviarNotificacionCiclo(
						"¡Secado terminado! (" + idMaq + ")",
						"La orden " + idOrd + " terminó de secarse. Saca la ropa para dejarla Lista para entregar."
					);
				} else {
					enviarNotificacionCiclo(
						"¡Lavado terminado! (" + idMaq + ")",
						"La orden " + idOrd + " terminó en " + idMaq + ". Saca la ropa y pásala a una secadora."
					);
				}
			}
		}, 1000);
	});
}

document.addEventListener("DOMContentLoaded", iniciarContadoresMaquinas);