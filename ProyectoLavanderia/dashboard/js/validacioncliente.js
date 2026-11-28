let nombre = document.getElementById("nombre");
let cedula = document.getElementById("cedula");
let telefono = document.getElementById("telefono");
let direccion = document.getElementById("direccion");
let correo = document.getElementById("correo");
let formcli = document.getElementById("form-clientes");

function voltearCamiseta(tarjeta) {
	if (tarjeta.classList.contains("volteada")) {
		tarjeta.classList.remove("volteada");
	} else {
		tarjeta.classList.add("volteada");
	}
}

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

function validarNombre(){
	let valor = nombre.value.trim();
	let nombreregex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;

	if(valor === ""){
		mostrarError(nombre, "error-nombre", "El nombre es obligatorio");
		return false;
	}
	if(!nombreregex.test(valor)){
		mostrarError(nombre, "error-nombre", "El nombre solo debe contener letras");
		return false;
	}
	if(valor.length < 3){
		mostrarError(nombre, "error-nombre", "Mínimo 3 caracteres");
		return false;
	}
	limpiarError(nombre, "error-nombre");
	return true;
}

function validarCedula(){
	let valor = cedula.value.trim();
	let cedularegex = /^\d{10}$/;

	if(valor === ""){
		mostrarError(cedula, "error-cedula", "La cédula es obligatoria");
		return false;
	}
	if(!cedularegex.test(valor)){
		mostrarError(cedula, "error-cedula", "La cédula debe tener exactamente 10 dígitos numéricos");
		return false;
	}
	limpiarError(cedula, "error-cedula");
	return true;
}

function validarTelefono(){
	let valor = telefono.value.trim();
	let telefonoregex = /^0\d{8,9}$/;

	if(valor === ""){
		mostrarError(telefono, "error-telefono", "El teléfono es obligatorio");
		return false;
	}
	if(!telefonoregex.test(valor)){
		mostrarError(telefono, "error-telefono", "Formato inválido (ej. 09xxxxxxxx o 02xxxxxxx)");
		return false;
	}
	limpiarError(telefono, "error-telefono");
	return true;
}

function validarDireccion(){
	let valor = direccion.value.trim();

	if(valor === ""){
		mostrarError(direccion, "error-direccion", "La dirección es obligatoria");
		return false;
	}
	if(valor.length < 5){
		mostrarError(direccion, "error-direccion", "La dirección debe tener al menos 5 caracteres");
		return false;
	}
	limpiarError(direccion, "error-direccion");
	return true;
}

function validarCorreo(){
	let valor = correo.value.trim();
	let correoregex = /^[^\s@]+@[^\s]+\.[^\s]+$/;

	if(valor === ""){
		mostrarError(correo, "error-correo", "El correo es obligatorio");
		return false;
	}
	if(!correoregex.test(valor)){
		mostrarError(correo, "error-correo", "El email no es válido");
		return false;
	}
	limpiarError(correo, "error-correo");
	return true;
}

nombre.addEventListener("input", validarNombre);
cedula.addEventListener("input", validarCedula);
telefono.addEventListener("input", validarTelefono);
direccion.addEventListener("input", validarDireccion);
correo.addEventListener("input", validarCorreo);

formcli.addEventListener("submit", (e) => {
	let nombreValido = validarNombre();
	let cedulaValida = validarCedula();
	let telefonoValido = validarTelefono();
	let direccionValida = validarDireccion();
	let correoValido = validarCorreo();

	if(!nombreValido || !cedulaValida || !telefonoValido || !direccionValida || !correoValido){
		e.preventDefault();
	}
});
