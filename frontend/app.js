function listar(){

fetch("http://192.168.1.50:8080/api/usuarios.php")
.then(res=>res.json())
.then(data=>{

let html="<table border='1'>";

html+="<tr><th>ID</th><th>Nombre</th><th>Usuario</th></tr>";

data.forEach(x=>{

html+=`
<tr>
<td>${x.id}</td>
<td>${x.nombre}</td>
<td>${x.user}</td>
</tr>
`;

});

html+="</table>";

document.getElementById("resultado").innerHTML=html;

});

}