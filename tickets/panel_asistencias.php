<?php
require 'config.php';
@session_start();

// (Opcional) proteger con login si lo deseas
if (!isset($_SESSION['nom_usu'])) {
     die("Acceso restringido");
}

// Conexión a base de datos
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_error) {
    die("Error de conexión");
}

// Total registrados
$total = $mysqli->query("SELECT COUNT(*) AS total FROM asistencias")->fetch_assoc()['total'];

// Últimos registrados
$ultimos_result = $mysqli->query("SELECT email, fecha, verificado_por FROM asistencias ORDER BY fecha DESC LIMIT 10");

$ultimos = [];
if ($ultimos_result) {
    while ($fila = $ultimos_result->fetch_assoc()) {
        $ultimos[] = $fila;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Asistencias</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 20px;
            text-align: center;
        }
        .contador {
            font-size: 4em;
            color: #007bff;
            margin-bottom: 10px;
        }
        .subtitulo {
            font-size: 1.2em;
            color: #444;
        }
        .tabla {
            margin-top: 30px;
            width: 100%;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            border-collapse: collapse;
        }
        .tabla th, .tabla td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
        }
        .tabla th {
            background-color: #007bff;
            color: white;
        }
        .tabla td {
            font-size: 0.9em;
        }
        @media (max-width: 600px) {
            .contador {
                font-size: 3em;
            }
            .tabla th, .tabla td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <h1>Asistencias Registradas</h1>
    <div class="contador" id="total"><?= $total ?></div>
    <div class="subtitulo">personas han ingresado</div>

    <table class="tabla">
        <tr><th>Correo</th><th>Fecha</th><th>Lector</th></tr>
        <tbody id="ultimos">
            <?php foreach ($ultimos as $r): ?>
            <tr>
                <td><?= htmlentities($r['email']) ?></td>
                <td><?= date('H:i:s', strtotime($r['fecha'])) ?></td>
                <td><?= htmlentities($r['verificado_por']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script>
    // Recarga parcial cada 10 segundos
    setInterval(() => {
        fetch('panel_asistencias_data.php')
            .then(res => res.json())
            .then(data => {
                document.getElementById('total').textContent = data.total;
                const tbody = document.getElementById('ultimos');
                tbody.innerHTML = '';
                data.ultimos.forEach(reg => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `<td>${reg.email}</td><td>${reg.fecha}</td><td>${reg.verificado_por}</td>`;
                    tbody.appendChild(tr);
                });
            });
    }, 5000);
    </script>
</body>
</html>
