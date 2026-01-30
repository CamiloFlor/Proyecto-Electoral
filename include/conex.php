<?php

// include('config.php');
$charset = 'utf-8';
$session_name = 'sesionPelectoral';
function Conectarse()
{
    $servername = 'localhost';
    $db = 'proyecto_electoral';
    $username = 'root';
    $password = '';
    $conn = mysqli_connect($servername, $username, $password, $db);
    if (!$conn) {
        exit('Error de Conexion: '.mysqli_connect_error());
    } else {
        return $conn;
    }
}
