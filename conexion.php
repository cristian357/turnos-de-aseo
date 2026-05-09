<?php

$server = "localhost";
$database = "hora_rios";
$username = "root";
$clave = "";

$db = mysqli_connect(
    $server,
    $username,
    $clave,
    $database
);

if (!$db) {
    die("Conexión fallida: " . mysqli_connect_error());
}



?>