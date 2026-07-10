<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>CRUD Usuarios</title>
</head>
<body>

<h2>Registro de Usuarios</h2>

<form id="frmUsuario">

Nombre:<br>
<input type="text" id="nombre"><br><br>

Usuario:<br>
<input type="text" id="user"><br><br>

<button type="button" onclick="registrar()">Registrar</button>

</form>

<hr>

<h2>Usuarios</h2>

<div id="resultado"></div>

<script>

fetch("http://192.168.1.50:8080/api/usuarios.php")
.then(r=>r.json())
.then(data=>{

let html="<table border='1'>";
html+="<tr><th>ID</th><th>Nombre</th><th>Usuario</th></tr>";

data.forEach(x=>{
html+=`<tr>
<td>${x.id}</td>
<td>${x.nombre}</td>
<td>${x.user}</td>
</tr>`;
});

html+="</table>";

document.getElementById("resultado").innerHTML=html;

});

function registrar(){

fetch("http://192.168.1.50:8080/api/usuarios.php",{

method:"POST",

headers:{
"Content-Type":"application/json"
},

body:JSON.stringify({

rol_id:1,
nombre:document.getElementById("nombre").value,
apePaterno:"Perez",
apeMaterno:"Lopez",
user:document.getElementById("user").value,
password:"123456",
estado:"Activo"

})

})

.then(r=>r.json())
.then(x=>{

alert("Registrado correctamente");

location.reload();

});

}

</script>

</body>
</html>