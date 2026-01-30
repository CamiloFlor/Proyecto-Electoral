<?php

// https://getbootstrap.com/docs/5.0/components/modal/
include_once 'conex.php';
header('Content-Type: text/html; charset='.$charset);
header('Cache-Control: no-cache, must-revalidate');
session_name($session_name);
session_start();
$conn = Conectarse();
function obtenerUsuarios()
{
    $conn = Conectarse();
    if (!$conn) {
        exit('Conexión fallida: '.mysqli_connect_error());
    }

    // Consulta a la tabla userprofile
    $sql = 'SELECT u.nombre, u.apellido, u.correo, pbl.nombre_poblacion FROM userprofile u LEFT JOIN poblacion pbl ON u.cod_poblacion = pbl.cod_poblacion';
    $resultado = mysqli_query($conn, $sql);

    if (!$resultado) {
        exit('Error en la consulta: '.mysqli_error($conn));
    }

    $usuarios = [];
    while ($row = mysqli_fetch_assoc($resultado)) {
        $usuarios[] = $row;
    }

    // Cierra la conexión
    mysqli_close($conn);

    return $usuarios;
}
switch ($_REQUEST['action']) {
    case 'Usuarios':
        $jTableResult = [];
        $jTableResult['rslt'] = '';
        $jTableResult['msj'] = '';
        $jTableResult['listaUsu'] = '
        <div class="container mt-4" >
            <div class="card shadow-lg" style="top: 25%; position:absolute; width: 85%; ">
                <div class="card-header bg-dark text-white text-center">
                    <h5 class="mb-0">Listado de Usuarios</h5>
                </div>
                <div class="card-body" >
                    <div style="overflow-x: auto; max-height: 400px;">
                        <table class="table table-bordered table-striped table-hover text-center" style="width: 100%;">
                            <thead class="thead-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Apellido</th>
                                    <th>Identificación</th>
                                    <th>Correo</th>
                                    <th>Estado</th>
                                    <th>Permisos</th>
                                </tr>
                            </thead>
                            <tbody>';

            $query = 'SELECT 
                    up.id_userprofile, 
                    up.nombre, 
                    up.apellido, 
                    up.numeroiden, 
                    up.correo, 
                    e.nombre AS estado_nom 
                FROM userprofile up 
                JOIN estado e ON up.id_estado = e.id_estado;';

            $resultado = mysqli_query($conn, $query);
            $numero = mysqli_num_rows($resultado);

            if ($numero == 0) {
                $jTableResult['listaUsu'] = '
                <div class="alert alert-warning text-center mt-3">
                    No existen coincidencias.
                </div>';
                $jTableResult['msj'] = 'NO EXISTEN Usuarios.';
                $jTableResult['rslt'] = '0';
            } else {
                while ($registro = mysqli_fetch_array($resultado)) {
                    $jTableResult['listaUsu'] .= '<tr>
                    <td>'.$registro['id_userprofile'].'</td>
                    <td>'.$registro['nombre'].'</td>
                    <td>'.$registro['apellido'].'</td>
                    <td>'.$registro['numeroiden'].'</td>
                    <td>'.$registro['correo'].'</td>
                    <td>'.$registro['estado_nom'].'</td>
                    <td>
                        <button id="btn_permiso" type="button" class="btn btn-success" 
                            data-id="'.$registro['id_userprofile'].'" 
                            data-bs-toggle="modal" 
                            data-bs-target="#staticBackdrop">
                            Gestionar
                        </button>
                    </td>
                </tr>';
                }

                $jTableResult['listaUsu'] .= '
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>';
            $jTableResult['msj'] = '';
            $jTableResult['rslt'] = '1';
        }

        echo json_encode($jTableResult);
        break;

    case 'permisoUsuario':
        $jTableResult = [];
        $jTableResult['rstl'] = '';
        $jTableResult['msj'] = '';
        $jTableResult['listaPermiso'] = '';
        $id_userprofile = mysqli_real_escape_string($conn, $_POST['id_userprofile']);

        // Consulta principal de usuario
        $query = "SELECT 
                up.id_userprofile, 
                up.nombre AS nom_usuario, 
                up.nombre_dos, 
                up.correo, 
                up.apellido, 
                up.numeroiden, 
                up.id_estado, 
                up.id_rol, 
                up.p_especial,
                r.nombre AS nom_rol, 
                e.nombre AS nom_estado, 
                td.nombre AS nom_doc
            FROM 
                userprofile up
            LEFT JOIN 
                tipodocumento td ON up.id_doc = td.id_doc
            LEFT JOIN 
                rol r ON up.id_rol = r.id_rol
            LEFT JOIN 
                estado e ON up.id_estado = e.id_estado
            WHERE 
                up.id_userprofile = '$id_userprofile'";

        $resultado = mysqli_query($conn, $query);

        if (!$resultado) {
            $jTableResult['msj'] = 'Error en la consulta SQL: '.mysqli_error($conn);
            $jTableResult['rstl'] = '0';
            echo json_encode($jTableResult);
            break;
        }

        if (mysqli_num_rows($resultado) == 0) {
            $jTableResult['msj'] = 'NO EXISTEN DATOS.';
            $jTableResult['rstl'] = '0';
        } else {
            $registro = mysqli_fetch_array($resultado);

            // Cargar roles
            $rolesOptions = "<option value='".$registro['id_rol']."'>".$registro['nom_rol'].' (Actual)</option>';
            $rolRes = mysqli_query($conn, "SELECT id_rol, nombre FROM rol WHERE id_rol != '".$registro['id_rol']."'");
            while ($rol = mysqli_fetch_array($rolRes)) {
                $rolesOptions .= "<option value='".$rol['id_rol']."'>".$rol['nombre'].'</option>';
            }

            // Cargar estados
            $estadoOptions = "<option value='".$registro['id_estado']."'>".$registro['nom_estado'].' (Actual)</option>';
            $estadoRes = mysqli_query($conn, "SELECT id_estado, nombre FROM estado WHERE id_estado != '".$registro['id_estado']."'");
            while ($est = mysqli_fetch_array($estadoRes)) {
                $estadoOptions .= "<option value='".$est['id_estado']."'>".$est['nombre'].'</option>';
            }

            // Opciones programa especial
            $opcionesPE = ['Articulacion con la Media', 'Victimas', 'Campesena'];
            $peOptions = "<option value='".$registro['p_especial']."'>".$registro['p_especial'].' (Actual)</option>';
            foreach ($opcionesPE as $pe) {
                if ($pe != $registro['p_especial']) {
                    $peOptions .= "<option value='$pe'>$pe</option>";
                }
            }

            // Construcción HTML con estilo Bootstrap
            $jTableResult['listaPermiso'] = '
            <div class="container-fluid">
                <h5 class="text-primary mb-3">📌 Información del Usuario</h5>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <strong>Nombre:</strong><br>
                        '.$registro['nom_usuario'].' '.$registro['nombre_dos'].' '.$registro['apellido'].'
                    </div>
                    <div class="col-md-6">
                        <strong>Tipo Documento:</strong><br>
                        '.$registro['nom_doc'].'
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Número Documento:</strong><br>
                        '.$registro['numeroiden'].'
                    </div>
                    <div class="col-md-6">
                        <strong>Correo:</strong><br>
                        '.$registro['correo'].'
                    </div>
                </div>

                <hr>
                <h5 class="text-primary mb-3">⚙️ Gestión de Permisos</h5>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Estado del Usuario</label>
                        <select class="form-select" id="id_estado">
                            '.$estadoOptions.'
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Rol del Usuario</label>
                        <select class="form-select" id="id_rol">
                            '.$rolesOptions.'
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label">Programa Especial</label>
                        <select class="form-select" id="p_especial">
                            '.$peOptions.'
                        </select>
                    </div>
                </div>
            </div>';

            $jTableResult['rstl'] = '1';
        }

        echo json_encode($jTableResult);
        break;

    case 'GestionPermiso':
        $jTableResult = [];
        $jTableResult['rstl'] = '';
        $jTableResult['msj'] = '';
        $jTableResult['listaPermiso'] = '';
        $id_userprofile = mysqli_real_escape_string($conn, $_POST['id_userprofile']);
        $id_rol = mysqli_real_escape_string($conn, $_POST['id_rol']);
        $id_estado = mysqli_real_escape_string($conn, $_POST['id_estado']);
        $p_especial = mysqli_real_escape_string($conn, $_POST['p_especial']);
        $query = "UPDATE userprofile 
          SET id_estado = '$id_estado',
              id_rol = '$id_rol',
              p_especial = '$p_especial'
          WHERE id_userprofile = '$id_userprofile'";
        $resultado = mysqli_query($conn, $query);
        if (!$resultado) {
            $jTableResult['msj'] = 'Error en la consulta SQL: '.mysqli_error($conn);
            $jTableResult['rstl'] = '0';
            echo json_encode($jTableResult);
            break;
        } else {
            $jTableResult['msj'] = 'Permisos Concedidos Exitosamente';
            $jTableResult['rstl'] = '1';
        }

        echo json_encode($jTableResult);
        break;
    case 'actualizarusuario':
        $jTableResult = [];
        $jTableResult['rstl'] = '';
        $jTableResult['msj'] = '';

        $id_userprofile = mysqli_real_escape_string($conn, $_SESSION['id_userprofile']);
        $nombre_imagen = '';

        // Procesar la carga de la imagen
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == UPLOAD_ERR_OK) {
            $imagen_temp = $_FILES['imagen']['tmp_name'];
            $nombre_imagen = basename($_FILES['imagen']['name']);
            $ruta_destino = 'uploads/'.$nombre_imagen; // Ruta donde se guardará la imagen

            // Mover la imagen al directorio de destino
            if (!move_uploaded_file($imagen_temp, $ruta_destino)) {
                $jTableResult['msj'] = 'Error al guardar la imagen.';
                $jTableResult['rstl'] = '0';
                echo json_encode($jTableResult);
                break;
            }
        }
        // Construir la consulta SQL
        $query = "UPDATE userprofile SET 
                        nombre = '".$_POST['nombre']."', 
                        nombre_dos = '".$_POST['nombre_dos']."', 
                        celular = '".$_POST['celular']."',
                        correo = '".$_POST['correo']."',
                        apellido = '".$_POST['apellido']."', 
                        apellido_dos = '".$_POST['apellido_dos']."'";

        // Si se ha cargado una imagen, agregarla a la consulta
        if ($nombre_imagen !== '') {
            $query .= ", imagen = '$nombre_imagen'";
        }

        $query .= " WHERE id_userprofile = '$id_userprofile';";

        try {
            if ($result = mysqli_query($conn, $query)) {
                mysqli_commit($conn);
                $jTableResult['msj'] = 'Registro guardado con éxito.';
                $jTableResult['rstl'] = '1';
            } else {
                throw new Exception(mysqli_error($conn));
            }
        } catch (mysqli_sql_exception $e) {
            mysqli_rollback($conn);
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $jTableResult['msj'] = 'Error: la identificación está duplicada. Por favor ingrese otra.';
            } else {
                $jTableResult['msj'] = 'Error al guardar: '.$e->getMessage();
            }
            $jTableResult['rstl'] = '0';
        }

        echo json_encode($jTableResult);
        break;
    case 'exportarUsuarios':
        // Limpiar cualquier salida previa
        ob_clean();

        // Realiza la consulta para obtener los datos que deseas exportar
        $usuarios = obtenerUsuarios();

        if (!empty($usuarios)) {
            // Nombre del archivo con timestamp
            $filename = 'usuarios_'.date('YmdHis').'.xls';

            // Establece los encabezados para forzar la descarga del archivo
            header('Content-Type: application/vnd.ms-excel');
            header("Content-Disposition: attachment; filename=$filename");
            header('Pragma: no-cache');
            header('Expires: 0');

            // Abre un flujo de salida (output stream)
            $output = fopen('php://output', 'w');

            // Escribe los nombres de las columnas manualmente
            $columnas = ['Nombre', 'Apellido', 'Correo Electrónico', 'Poblacion'];
            fputcsv($output, $columnas, "\t");

            // Escribe los valores de cada fila
            foreach ($usuarios as $usuario) {
                $fila = [
                    $usuario['nombre'],
                    $usuario['apellido'],
                    $usuario['correo'],
                    $usuario['nombre_poblacion'],
                ];
                fputcsv($output, $fila, "\t");
            }

            // Cierra el flujo de salida
            fclose($output);
            exit;
        } else {
            echo json_encode([
                'rstl' => '0',
                'msj' => 'No hay datos a exportar.',
            ]);
        }
        break;
    case 'miperfil':
        $jTableResult = [];
        $jTableResult['status'] = 'error';
        $jTableResult['card'] = '';
        $id_user = $_SESSION['id_userprofile'];

        $busqueda = "
            SELECT id_userprofile, nombre, apellido, correo, p_especial
            FROM userprofile
            WHERE id_userprofile = '$id_user'
        ";

        $resultado = mysqli_query($conn, $busqueda);
        if ($fila = mysqli_fetch_assoc($resultado)) {
            $nombre = $fila['nombre'];
            $apellido = $fila['apellido'];
            $correo = $fila['correo'];
            $p_especial = $fila['p_especial'];

            // Tarjeta con los datos del perfil
            $html = '
            <div class="card shadow border-0" style="max-width: 500px; margin: auto; top: 15rem;">
                <div class="card-body">
                    <h5 class="card-title text-center mb-4"><i class="bi bi-person-circle"></i> Mi Perfil</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Nombre:</strong> '.htmlspecialchars($nombre).'</li>
                        <li class="list-group-item"><strong>Apellido:</strong> '.htmlspecialchars($apellido).'</li>
                        <li class="list-group-item"><strong>Correo:</strong> '.htmlspecialchars($correo).'</li>
                        <li class="list-group-item"><strong>Programa :</strong> '.htmlspecialchars($p_especial).'</li>
                    </ul>
                </div>
            </div>';

            $jTableResult['status'] = 'ok';
            $jTableResult['card'] = $html;
        }

        echo json_encode($jTableResult);
        break;
}

mysqli_close($conn);
