<?php

$conexion = new mysqli(
    "localhost",
    "root",
    "",
    "ciad_boutique"
);

if($conexion->connect_error){
    die("Error de conexión");
}

?>