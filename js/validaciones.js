const correo = document.getElementById("correo");
const usuario = document.getElementById("usuario");
const password = document.getElementById("password");
const repit = document.getElementById("repit");
const boton = document.getElementById("btnGuardar");

function validarCorreo(){

if(correo.value.trim() === ""){
document.getElementById("errorCorreo").innerText = "Debe ingresar un correo";
}
else if(!correo.value.includes("@")){
document.getElementById("errorCorreo").innerText = "Correo inválido";
}
else{
document.getElementById("errorCorreo").innerText = "";
}

verificarFormulario();

}

function validarUsuario(){

if(usuario.value.trim() === ""){
document.getElementById("errorUsuario").innerText = "Debe ingresar un usuario";
}
else if(usuario.value.length < 3){
document.getElementById("errorUsuario").innerText = "Usuario mínimo 3 caracteres";
}
else{
document.getElementById("errorUsuario").innerText = "";
}

verificarFormulario();

}

function validarPassword(){

if(password.value.length < 4){
document.getElementById("errorPassword").innerText = "Contraseña mínimo 4 caracteres";
}
else{
document.getElementById("errorPassword").innerText = "";
}

verificarFormulario();

}

function validarRepit(){

if(repit.value !== password.value){
document.getElementById("errorRepit").innerText = "Las contraseñas no coinciden";
}
else{
document.getElementById("errorRepit").innerText = "";
}

verificarFormulario();

}

function verificarFormulario(){

if(
correo.value.trim() !== "" &&
correo.value.includes("@") &&
usuario.value.length >= 3 &&
password.value.length >= 4 &&
repit.value === password.value
){
boton.disabled = false;
}else{
boton.disabled = true;
}

}

/* VALIDACION EN TIEMPO REAL */

correo.addEventListener("input", validarCorreo);
usuario.addEventListener("input", validarUsuario);
password.addEventListener("input", validarPassword);
repit.addEventListener("input", validarRepit);



function validarRepit(){

if(repit.value !== password.value){
document.getElementById("errorRepit").innerText = "Las contraseñas no coinciden";
}else{
document.getElementById("errorRepit").innerText = "";
}

verificarFormulario();

}

repit.addEventListener("input", validarRepit);
password.addEventListener("input", validarRepit);

function validarUsuario(){

let valor = usuario.value;

if(valor.length < 3){
document.getElementById("errorUsuario").innerText = "Usuario mínimo 3 caracteres";
return;
}

fetch("verificar_usuario.php?usuario=" + valor)
.then(res => res.text())
.then(data => {

if(data === "existe"){
document.getElementById("errorUsuario").innerText = "El usuario ya existe";
boton.disabled = true;
}else{
document.getElementById("errorUsuario").innerText = "";
verificarFormulario();
}

});

}

usuario.addEventListener("input", validarUsuario);

const mensajeUsuario = document.getElementById("mensajeUsuario");

usuario.addEventListener("input", function(){

let valor = usuario.value;

fetch("verificar_usuario.php?usuario=" + valor)

.then(res => res.text())
.then(data => {

if(data == "existe"){
mensajeUsuario.innerText = "⚠ El nombre de usuario ya existe";
}else{
mensajeUsuario.innerText = "";
}

});

});