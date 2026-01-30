<?php

// https://getbootstrap.com/docs/5.0/components/modal/
include_once 'conex.php';
header('Content-Type: text/html; charset='.$charset);
header('Cache-Control: no-cache, must-revalidate');
session_name($session_name);
session_start();
require __DIR__.'/../vendor/autoload.php';
require __DIR__.'/../vendor/autoload.php';

$conn = Conectarse();
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'guardar_e14':
        $jTableResult = [];
        $jTableResult['estado'] = 'error';
        $jTableResult['mensaje'] = 'Error al guardar';

        if (!isset($_FILES['archivo_e14']) || $_FILES['archivo_e14']['error'] != 0) {
            $jTableResult['mensaje'] = 'Debe cargar el archivo PDF';
            echo json_encode($jTableResult);
            break;
        }

        // Crear carpeta si no existe
        $rutaCarpeta = 'archivos/e14/';
        if (!is_dir($rutaCarpeta)) {
            mkdir($rutaCarpeta, 0777, true);
        }

        // Validar extensión
        $nombreArchivo = $_FILES['archivo_e14']['name'];
        $extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));

        if ($extension != 'pdf') {
            $jTableResult['mensaje'] = 'El archivo debe ser PDF';
            echo json_encode($jTableResult);
            break;
        }

        // Generar nombre único
        $nuevoNombre = 'e14_'.time().'_'.rand(1000, 9999).'.pdf';
        $rutaFinal = $rutaCarpeta.$nuevoNombre;

        if (!move_uploaded_file($_FILES['archivo_e14']['tmp_name'], $rutaFinal)) {
            $jTableResult['mensaje'] = 'Error al subir el archivo';
            echo json_encode($jTableResult);
            break;
        }

        // Recibir arrays
        $dependencias = $_POST['dependencia'];
        $votos = $_POST['votos'];

        if (empty($dependencias) || empty($votos)) {
            $jTableResult['mensaje'] = 'Debe ingresar dependencias y votos';
            echo json_encode($jTableResult);
            break;
        }

        // Insertar registros
        for ($i = 0; $i < count($dependencias); ++$i) {
            $dependencia = mysqli_real_escape_string($conn, $dependencias[$i]);
            $voto = (int) $votos[$i];
            $rutaGuardar = mysqli_real_escape_string($conn, $rutaFinal);

            $sql = "INSERT INTO coordinador_testigo (e14, dependencia, votos)
                VALUES ('$rutaGuardar', '$dependencia', $voto)";

            mysqli_query($conn, $sql);
        }

        $jTableResult['estado'] = 'ok';
        $jTableResult['mensaje'] = 'E14 guardado correctamente';

        echo json_encode($jTableResult);

        break;
}

mysqli_close($conn);
