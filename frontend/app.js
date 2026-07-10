const API="http://192.168.1.50:8080/api";

cargarRoles();
listar();

function cargarRoles(){

fetch(API+"/roles.php")
.then(r=>r.json())
.then(data=>{

let html="";

data.forEach(x=>{

html+=`<option value="${x.id}">${x.nombre}</option>`;

});

document.getElementById("rol").innerHTML=html;

});

}

function listar(){

fetch(API+"/usuarios.php")
.then(r=>r.json())
.then(data=>{

let html="";

data.forEach(x=>{

html+=`

<tr>

<td>${x.id}</td>
<td>${x.nombre}</td>
<td>${x.user}</td>

</tr>

`;

});

document.getElementById("tabla").innerHTML=html;

});

}

document.getElementById("frmUsuario").addEventListener("submit",function(e){

e.preventDefault();

fetch(API+"/usuarios.php",{

method:"POST",

headers:{

"Content-Type":"application/json"

},

body:JSON.stringify({

rol_id:document.getElementById("rol").value,
nombre:document.getElementById("nombre").value,
apePaterno:document.getElementById("apePaterno").value,
apeMaterno:document.getElementById("apeMaterno").value,
user:document.getElementById("user").value,
password:document.getElementById("password").value,
estado:document.getElementById("estado").value

})

})

.then(r=>r.json())

.then(()=>{

alert("Registrado");

listar();

});

});