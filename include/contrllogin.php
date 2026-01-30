<?php

// https://getbootstrap.com/docs/5.0/components/modal/
include_once 'conex.php';
header('Content-Type: text/html; charset='.$charset);
header('Cache-Control: no-cache, must-revalidate');
session_name($session_name);
session_start();
require __DIR__.'/../vendor/autoload.php';
require __DIR__.'/../vendor/autoload.php';
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

$conn = Conectarse();
$action = $_GET['action'] ?? $_POST['action'] ?? '';
function convertirFecha($fecha)
{
    $fecha = str_replace('/', '-', $fecha);
    $fechaObj = date_create_from_format('d-m-Y', $fecha);

    return $fechaObj ? $fechaObj->format('Y-m-d') : null;
}
switch ($action) {
    case 'confirmar':
        $jTableResult = [];
        $jTableResult['validacion'] = '';
        $jTableResult['estado'] = '';

        // Buscar el hash de la contraseña basada en correo y número de identificación
        $query = 'SELECT id_userprofile, id_estado, nombre, apellido, id_rol, correo, numeroiden, clave, p_especial
                    FROM userprofile
                    WHERE numeroiden = ?';
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $_POST['numeroiden']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            $jTableResult['validacion'] = 'no';
        } else {
            $user = $result->fetch_assoc();

            // Verificar la contraseña usando password_verify
            if (password_verify($_POST['clave'], $user['clave'])) {
                $jTableResult['validacion'] = 'si';

                if ($user['id_estado'] == '1') {
                    $jTableResult['estado'] = 'A';
                    $_SESSION['usuLog'] = $user['nombre'].' '.$user['apellido'];
                    $_SESSION['id_userprofile'] = $user['id_userprofile'];
                    $_SESSION['id_rol'] = $user['id_rol'];
                    $_SESSION['p_especial'] = $user['p_especial'];
                } else {
                    $jTableResult['estado'] = 'I';
                }
            } else {
                $jTableResult['validacion'] = 'no'; // Contraseña incorrecta
            }
        }

        $stmt->close();
        echo json_encode($jTableResult);
        break;
    case 'registroUsuNew':
        $jTableResult = [];
        $jTableResult['rstl'] = '';
        $jTableResult['msj'] = '';

        // Encriptar la contraseña
        $clave = password_hash($_POST['clave_registro'], PASSWORD_BCRYPT);

        // Construir la consulta SQL
        $id_tpdoc = isset($_POST['id_tpdoc']) && !empty($_POST['id_tpdoc']) ? $_POST['id_tpdoc'] : null;
        $numeroiden_registro = isset($_POST['numeroiden_registro']) && !empty($_POST['numeroiden_registro']) ? $_POST['numeroiden_registro'] : null;
        $clave = isset($clave) && !empty($clave) ? $clave : null; // Asumiendo que $clave ya está definida previamente
        $nameusu = isset($_POST['nameusu']) && !empty($_POST['nameusu']) ? $_POST['nameusu'] : null;
        $cod_poblacion_regis = isset($_POST['cod_poblacion_regis']) && !empty($_POST['cod_poblacion_regis']) ? $_POST['cod_poblacion_regis'] : null;
        $id_genero = isset($_POST['id_genero']) && !empty($_POST['id_genero']) ? $_POST['id_genero'] : null;
        $celular = isset($_POST['celular']) && !empty($_POST['celular']) ? $_POST['celular'] : null;
        $correo_registro = isset($_POST['correo_registro']) && !empty($_POST['correo_registro']) ? $_POST['correo_registro'] : null;
        $apellidoUsu = isset($_POST['apellidoUsu']) && !empty($_POST['apellidoUsu']) ? $_POST['apellidoUsu'] : null;
        $cod_dpto = isset($_POST['cod_dpto']) && !empty($_POST['cod_dpto']) ? $_POST['cod_dpto'] : null;
        $cod_municipio = isset($_POST['cod_municipio']) && !empty($_POST['cod_municipio']) ? $_POST['cod_municipio'] : null;
        $cod_poblado = isset($_POST['cod_poblado']) && !empty($_POST['cod_poblado']) ? $_POST['cod_poblado'] : null;

        $query = 'INSERT INTO userprofile SET
            id_doc = '.($id_tpdoc !== null ? "'$id_tpdoc'" : 'NULL').', 
            numeroiden = '.($numeroiden_registro !== null ? "'$numeroiden_registro'" : 'NULL').', 
            clave = '.($clave !== null ? "'$clave'" : 'NULL').', 
            nombre = '.($nameusu !== null ? "'$nameusu'" : 'NULL').', 
            fecha_registro = NOW(),
            id_estado = 1,
            id_rol = 5,
            cod_poblacion = '.($cod_poblacion_regis !== null ? "'$cod_poblacion_regis'" : 'NULL').',
            id_genero = '.($id_genero !== null ? "'$id_genero'" : 'NULL').',
            celular = '.($celular !== null ? "'$celular'" : 'NULL').',
            correo = '.($correo_registro !== null ? "'$correo_registro'" : 'NULL').',
            apellido = '.($apellidoUsu !== null ? "'$apellidoUsu'" : 'NULL').', 
            cod_dpto = '.($cod_dpto !== null ? "'$cod_dpto'" : 'NULL').', 
            cod_municipio = '.($cod_municipio !== null ? "'$cod_municipio'" : 'NULL').', 
            cod_poblado = '.($cod_poblado !== null ? "'$cod_poblado'" : 'NULL').';';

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
    case 'confirmarCcontraseña':
        $jTableResult = [];
        $jTableResult['validacion'] = '';
        $jTableResult['estado'] = '';

        // Buscar el hash de la contraseña basada en número de identificación y el id de usuario en la sesión
        $query = 'SELECT id_userprofile, numeroiden, clave, id_estado 
                    FROM userprofile
                    WHERE numeroiden = ? 
                    AND id_userprofile = ?';
        $stmt = $conn->prepare($query);
        $stmt->bind_param('si', $_POST['numeroiden'], $_SESSION['id_userprofile']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            $jTableResult['validacion'] = 'no';
        } else {
            $user = $result->fetch_assoc();

            // Verificar la contraseña usando password_verify
            if (password_verify($_POST['contraseña'], $user['clave'])) {
                $jTableResult['validacion'] = 'si';
                $jTableResult['estado'] = $user['id_estado'] == '1' ? 'A' : 'I';
            } else {
                $jTableResult['msj'] = 'Contraseña Incorrecta'; // Contraseña incorrecta
            }
        }

        $stmt->close();
        echo json_encode($jTableResult);
        break;
    case 'salir':
        $jTableResult = [];
        unset($_SESSION['usuLog']);
        unset($_SESSION['id_userprofile']);
        unset($_SESSION['id_rol']);
        unset($_SESSION['correo']);
        session_destroy();
        echo json_encode($jTableResult);
        break;
    case 'restablecerClave':
        $jTableResult = [];
        $jTableResult['rslt'] = '0';
        $jTableResult['msj'] = 'Error al procesar solicitud.';

        $correo = trim($_POST['correo'] ?? '');
        $numeroiden = trim($_POST['numeroiden'] ?? '');

        if (!$correo || !$numeroiden) {
            $jTableResult['msj'] = 'Datos incompletos.';
            echo json_encode($jTableResult);
            break;
        }

        $query = "SELECT id_userprofile FROM userprofile WHERE numeroiden = '$numeroiden' AND correo = '$correo'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) === 0) {
            $jTableResult['msj'] = 'Usuario no encontrado con los datos ingresados.';
            echo json_encode($jTableResult);
            break;
        }

        $row = mysqli_fetch_assoc($result);
        $id_user = $row['id_userprofile'];

        // Generar nueva clave aleatoria
        $nuevaClave = bin2hex(random_bytes(4)); // Ej: 8 caracteres
        $claveHasheada = password_hash($nuevaClave, PASSWORD_BCRYPT);

        // Actualizar en base de datos
        $update = "UPDATE userprofile SET clave = '$claveHasheada' WHERE id_userprofile = '$id_user'";
        if (!mysqli_query($conn, $update)) {
            $jTableResult['msj'] = 'Error al actualizar la contraseña.';
            echo json_encode($jTableResult);
            break;
        }

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'flortasconjersoncamilo@gmail.com';
            $mail->Password = 'ldiv cexj qoxb viyr';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('flortasconjersoncamilo@gmail.com', 'SENA Programas Especiales');
            $mail->addAddress($correo);
            $mail->isHTML(true);
            $mail->Subject = 'Restablecimiento de contraseña';
            $mail->Body = "
                <p>Hola,</p>
                <p>Se ha generado una nueva contraseña para tu cuenta:</p>
                <p><strong>$nuevaClave</strong></p>
                <p>Te recomendamos cambiarla una vez inicies sesión.</p>
            ";

            $mail->send();

            $jTableResult['rslt'] = '1';
            $jTableResult['msj'] = 'La nueva contraseña fue enviada a tu correo.';
        } catch (Exception $e) {
            $jTableResult['msj'] = "Error al enviar el correo: {$mail->ErrorInfo}";
        }

        echo json_encode($jTableResult);
        break;
}
mysqli_close($conn);
