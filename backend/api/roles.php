<?php

header("Content-Type: application/json");
include("../config/conexion.php");

$sql=$conexion->query("SELECT * FROM roles");

echo json_encode($sql->fetchAll(PDO::FETCH_ASSOC));