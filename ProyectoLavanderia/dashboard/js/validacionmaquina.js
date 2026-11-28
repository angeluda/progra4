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

// Variables del formulario de Máquinas
let idmaquina = document.getElementById("id_maquina");
let capacidad = document.getElementById("capacidad");
let precio = document.getElementById("precio");
let tipo = document.getElementById("tipo");
let ocupado = document.getElementById("ocupado");
let formmaqui = document.getElementById("form-maquinas");

function validarIdMaquina(){
	let valor = idmaquina.value.trim();
	if(valor === ""){
		mostrarError(idmaquina, "error-id_maquina", "El ID de máquina es obligatorio");
		return false;
	}
	limpiarError(idmaquina, "error-id_maquina");
	return true;
}

function validarCapacidad(){
	let valor = capacidad.value.trim();
	let regex = /^\d+(\.\d+)?$/;

	if(valor === ""){
		mostrarError(capacidad, "error-capacidad", "La capacidad es obligatoria");
		return false;
	}
	if(!regex.test(valor) || parseFloat(valor) <= 0){
		mostrarError(capacidad, "error-capacidad", "Ingrese un valor numérico válido mayor a 0");
		return false;
	}
	limpiarError(capacidad, "error-capacidad");
	return true;
}

function validarPrecio(){
	let valor = precio.value.trim();
	let regex = /^\d+(\.\d{1,2})?$/;

	if(valor === ""){
		mostrarError(precio, "error-precio", "El precio es obligatorio");
		return false;
	}
	if(!regex.test(valor) || parseFloat(valor) < 0){
		mostrarError(precio, "error-precio", "Ingrese un precio válido (ej. 15.50)");
		return false;
	}
	limpiarError(precio, "error-precio");
	return true;
}

function validarTipo(){
	let valor = tipo.value.trim();
	let regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;

	if(valor === ""){
		mostrarError(tipo, "error-tipo", "El tipo es obligatorio");
		return false;
	}
	if(!regex.test(valor)){
		mostrarError(tipo, "error-tipo", "El tipo solo debe contener letras");
		return false;
	}
	limpiarError(tipo, "error-tipo");
	return true;
}

function validarOcupado(){
	let valor = ocupado.value.trim().toLowerCase();

	if(valor === ""){
		mostrarError(ocupado, "error-ocupado", "Este campo es obligatorio");
		return false;
	}
	if(valor !== "si" && valor !== "no" && valor !== "s" && valor !== "n"){
		mostrarError(ocupado, "error-ocupado", "Escriba 'Sí' o 'No'");
		return false;
	}
	limpiarError(ocupado, "error-ocupado");
	return true;
}

idmaquina.addEventListener("input", validarIdMaquina);
capacidad.addEventListener("input", validarCapacidad);
precio.addEventListener("input", validarPrecio);
tipo.addEventListener("input", validarTipo);
ocupado.addEventListener("input", validarOcupado);


formmaqui.addEventListener("submit", (e) => {
	let v1 = validarIdMaquina();
	let v2 = validarCapacidad();
	let v3 = validarPrecio();
	let v4 = validarTipo();
	let v5 = validarOcupado();

	if(!v1 || !v2 || !v3 || !v4 || !v5){
		e.preventDefault();
	}
});