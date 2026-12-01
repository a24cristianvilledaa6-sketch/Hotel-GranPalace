<?php
function inicializarHistorial($conexion) {
    $conexion->query("CREATE TABLE IF NOT EXISTS historial_admin (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        accion VARCHAR(100) NOT NULL,
        descripcion TEXT NOT NULL,
        id_reserva INT NULL,
        id_habitacion INT NULL,
        realizado_por VARCHAR(120) NOT NULL DEFAULT 'Sistema',
        creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_historial_fecha (creado_en),
        INDEX idx_historial_reserva (id_reserva)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
}

function registrarEvento($conexion, $accion, $descripcion, $idReserva = null, $idHabitacion = null, $realizadoPor = 'Sistema') {
    $stmt = $conexion->prepare("INSERT INTO historial_admin (accion, descripcion, id_reserva, id_habitacion, realizado_por) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) return false;
    $stmt->bind_param('ssiis', $accion, $descripcion, $idReserva, $idHabitacion, $realizadoPor);
    return $stmt->execute();
}
