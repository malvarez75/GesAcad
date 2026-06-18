<?php
@session_start();

require 'config.php';

$mensaje = '';
$clase = '';

/*if (!isset($_SESSION['nom_usu']) || empty($_SESSION['nom_usu'])) {
    $mensaje = '🚫 Acceso denegado: debe iniciar sesión como lector autorizado.';
    $clase = 'error';
}else{
    $mensaje =  "El usuario Es :" . $_SESSION['nom_usu'] . "<br>";
    $clase = 'exito';
}*/

// Verificar que el lector esté autenticado
if (!isset($_SESSION['nom_usu']) || empty($_SESSION['nom_usu'])) {
    $mensaje = '🚫 Acceso denegado: debe iniciar sesión como lector autorizado.';
    $clase = 'error';
} elseif (!isset($_GET['token'])) {
    $mensaje = '⚠️ Código QR inválido o incompleto.';
    $clase = 'alerta';
} else {
    $token = base64_decode($_GET['token']);
    $partes = explode('|', $token);

    if (count($partes) !== 2) {
        $mensaje = '❌ Token inválido.';
        $clase = 'error';
    } else {
        $email = $partes[0];
        $timestamp = (int) $partes[1];

        // Conexión a BD
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($mysqli->connect_error) {
            $mensaje = '❌ Error de conexión a base de datos.';
            $clase = 'error';
        } else {
            // Verificar si ya está registrado ese token
            $query = $mysqli->prepare("SELECT id FROM asistencias WHERE token = ?");
            $query->bind_param("s", $_GET['token']);
            $query->execute();
            $query->store_result();

            if ($query->num_rows > 0) {
                $mensaje = "ℹ️ Ya se había registrado asistencia para <strong>$email</strong>.";
                $clase = 'info';
            } else {
                $lector = $_SESSION['nom_usu'];
                $stmt = $mysqli->prepare("INSERT INTO asistencias (email, token, ip, user_agent, verificado_por) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $email, $_GET['token'], $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT'], $lector);
                if ($stmt->execute()) {
                    $mensaje = "✅ Asistencia registrada para <strong>$email</strong> por <strong>$lector</strong>.";
                    $clase = 'exito';
                } else {
                    $mensaje = '❌ Error al registrar la asistencia.';
                    $clase = 'error';
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificación de Asistencia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: sans-serif;
            background: #f4f4f4;
            padding: 20px;
            text-align: center;
        }
        .mensaje {
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
            max-width: 90%;
            font-size: 1.2em;
            margin-top: 30px;
        }
        .exito { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .alerta { background: #fff3cd; color: #856404; }
        .info { background: #cce5ff; color: #004085; }
    </style>
</head>
<body>
    <h1>Control de Asistencia</h1>
    <div class="mensaje <?= $clase ?>">
        <?= $mensaje ?>
    </div>
    <button onclick="cerrarVentana()" style="margin-top: 20px; padding: 12px 24px; font-size: 16px; border: none; border-radius: 8px; background-color: #007bff; color: white;">
        Cerrar y volver al escáner
    </button>

    <script>
    function cerrarVentana() {
        if (window.history.length > 1) {
            window.history.back();
        } else {
            window.close();
        }
    }
    </script>

</body>
</html>


