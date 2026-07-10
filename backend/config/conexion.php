<?php

$host="mariadb";
$db="bd_ventas";
$user="root";
$password="root";

try{
    $conexion=new PDO("mysql:host=$host;dbname=$db;charset=utf8",$user,$password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    die($e->getMessage());
}