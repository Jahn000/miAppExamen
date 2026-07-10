<?php

header("Content-Type: application/json");
include("../config/conexion.php");

$metodo=$_SERVER["REQUEST_METHOD"];

switch($metodo){

case "GET":

$sql=$conexion->query("SELECT * FROM usuarios");

echo json_encode($sql->fetchAll(PDO::FETCH_ASSOC));

break;

case "POST":

$data=json_decode(file_get_contents("php://input"),true);

$sql=$conexion->prepare("INSERT INTO usuarios(rol_id,nombre,apePaterno,apeMaterno,user,password,estado)
VALUES(?,?,?,?,?,?,?)");

$sql->execute([
$data["rol_id"],
$data["nombre"],
$data["apePaterno"],
$data["apeMaterno"],
$data["user"],
$data["password"],
$data["estado"]
]);

echo json_encode(["mensaje"=>"Registrado"]);

break;

case "PUT":

$data=json_decode(file_get_contents("php://input"),true);

$id=$_GET["id"];

$sql=$conexion->prepare("UPDATE usuarios
SET
rol_id=?,
nombre=?,
apePaterno=?,
apeMaterno=?,
user=?,
password=?,
estado=?
WHERE id=?");

$sql->execute([
$data["rol_id"],
$data["nombre"],
$data["apePaterno"],
$data["apeMaterno"],
$data["user"],
$data["password"],
$data["estado"],
$id
]);

echo json_encode(["mensaje"=>"Actualizado"]);

break;

case "DELETE":

$id=$_GET["id"];

$sql=$conexion->prepare("DELETE FROM usuarios WHERE id=?");

$sql->execute([$id]);

echo json_encode(["mensaje"=>"Eliminado"]);

break;

}