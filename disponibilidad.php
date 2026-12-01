<?php
include 'conexion.php';
header('Content-Type: application/json; charset=utf-8');

$dia = $_GET['dia'] ?? '';
$duracion = filter_var($_GET['duracion'] ?? 1, FILTER_VALIDATE_INT);
$fecha = DateTime::createFromFormat('!Y-m-d', $dia);
if (!$fecha || $fecha->format('Y-m-d') !== $dia || !$duracion || $duracion < 1 || $duracion > 365) {
    echo json_encode(['error' => 'Fecha o duración no válida.']);
    exit;
}

$fin = (clone $fecha)->modify('+' . $duracion . ' days')->format('Y-m-d');
$sql = "SELECT h.id, h.tamano, h.piso FROM habitaciones h
        WHERE NOT EXISTS (
            SELECT 1 FROM reserva r
            WHERE r.id_habitacion = h.id
              AND r.dia < ?
              AND DATE_ADD(r.dia, INTERVAL r.reserva_durante DAY) > ?
        ) ORDER BY h.id ASC";
$stmt = $conexion->prepare($sql);
$stmt->bind_param('ss', $fin, $dia);
$stmt->execute();
$resultado = $stmt->get_result();
$habitaciones = [];
while ($habitacion = $resultado->fetch_assoc()) {
    $habitaciones[] = $habitacion;
}
echo json_encode($habitaciones, JSON_UNESCAPED_UNICODE);
