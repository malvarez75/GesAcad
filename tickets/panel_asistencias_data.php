<?php
require 'config.php';

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'DB connection']);
    exit;
}

$total = $mysqli->query("SELECT COUNT(*) AS total FROM asistencias")->fetch_assoc()['total'];
$ultimos_result = $mysqli->query("SELECT email, DATE_FORMAT(fecha, '%H:%i:%s') as fecha, verificado_por FROM asistencias ORDER BY fecha DESC LIMIT 10");

$ultimos = [];
if ($ultimos_result) {
    while ($fila = $ultimos_result->fetch_assoc()) {
        $ultimos[] = $fila;
    }
}

header('Content-Type: application/json');
echo json_encode([
    'total' => $total,
    'ultimos' => $ultimos
]);
$mysqli->close();
?>