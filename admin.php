<?php
session_start();
include 'conexion.php';

// Control de Acceso: Redirigir al login si no ha iniciado sesión
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: login.php");
    exit();
}

require_once 'historial.php';
inicializarHistorial($conexion);

// Procesar cierre de sesión (Logout)
if (isset($_GET['logout'])) {
    registrarEvento($conexion, 'Cierre de sesión', 'El administrador cerró sesión en el panel.', null, null, $_SESSION['admin_usuario'] ?? 'Administrador');
    session_destroy();
    header("Location: login.php");
    exit();
}

$mensaje = "";
$archivoContenido = __DIR__ . '/contenido.json';
$contenidoSitio = is_file($archivoContenido) ? (json_decode(file_get_contents($archivoContenido), true) ?: []) : [];
$imagenesPredeterminadas = [
    'individual' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=900&q=85',
    'doble' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=85',
    'triple' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=900&q=85',
    'suite' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=900&q=85',
    'suite presidencial' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=900&q=85'
];
$preciosPredeterminados = [
    'individual' => 600,
    'doble' => 950,
    'triple' => 1400,
    'suite' => 2500,
    'suite presidencial' => 4500
];
$contenidoSitio['habitaciones'] = array_merge($imagenesPredeterminadas, $contenidoSitio['habitaciones'] ?? []);
$contenidoSitio['precios'] = array_merge($preciosPredeterminados, $contenidoSitio['precios'] ?? []);
$contenidoSitio['hero'] = $contenidoSitio['hero'] ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1920&q=80';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_imagenes'])) {
    $hero = trim($_POST['hero'] ?? '');
    $nuevasImagenes = [];
    $nuevosPrecios = [];
    $mensajeValidacion = '';
    foreach ($imagenesPredeterminadas as $tipo => $urlBase) {
        $nuevasImagenes[$tipo] = trim($_POST['habitaciones'][$tipo] ?? $urlBase);
    }
    $urls = array_merge(['hero' => $hero], $_POST['habitaciones'] ?? []);
    $validas = true;
    foreach ($urls as $url) {
        if (!filter_var($url, FILTER_VALIDATE_URL) || !in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true)) {
            $validas = false;
            break;
        }
    }
    foreach ($preciosPredeterminados as $tipo => $precioPredeterminado) {
        $precioIngresado = $_POST['precios'][$tipo] ?? '';
        if (!is_numeric($precioIngresado) || (float)$precioIngresado < 0) {
            $validas = false;
            break;
        }
        $nuevosPrecios[$tipo] = round((float)$precioIngresado, 2);
    }
    if ($validas) {
        $tiposHabitacion = array_keys($nuevasImagenes);
        for ($i = 0; $i < count($tiposHabitacion); $i++) {
            for ($j = $i + 1; $j < count($tiposHabitacion); $j++) {
                $tipoA = $tiposHabitacion[$i];
                $tipoB = $tiposHabitacion[$j];
                if ($nuevosPrecios[$tipoA] !== $nuevosPrecios[$tipoB] && $nuevasImagenes[$tipoA] === $nuevasImagenes[$tipoB]) {
                    $validas = false;
                    $mensajeValidacion = 'No uses la misma imagen en habitaciones con precios diferentes.';
                    break 2;
                }
            }
        }
    }
    if ($validas) {
        $contenidoSitio = ['hero' => $hero, 'habitaciones' => $nuevasImagenes, 'precios' => $nuevosPrecios];
        if (file_put_contents($archivoContenido, json_encode($contenidoSitio, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX) !== false) {
            registrarEvento($conexion, 'Contenido del sitio actualizado', 'Se actualizaron imágenes o tarifas de habitaciones.', null, null, $_SESSION['admin_usuario'] ?? 'Administrador');
            $mensaje = "<div class='rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-800 mb-6'>Imágenes y precios actualizados correctamente.</div>";
        } else {
            $mensaje = "<div class='rounded-xl border border-rose-200 bg-rose-50 px-5 py-4 text-rose-800 mb-6'>No se pudieron guardar. Verifica que la carpeta del proyecto tenga permisos de escritura.</div>";
        }
    } else {
        $detalleError = $mensajeValidacion ?: 'Revisa que las imágenes tengan URLs http/https válidas y que los precios sean números iguales o mayores a cero.';
        $mensaje = "<div class='rounded-xl border border-rose-200 bg-rose-50 px-5 py-4 text-rose-800 mb-6'>" . htmlspecialchars($detalleError, ENT_QUOTES, 'UTF-8') . "</div>";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['liberar_habitacion'])) {
    $idHabitacion = intval($_POST['id_habitacion'] ?? 0);
    if ($idHabitacion > 0 && $conexion->query("UPDATE habitaciones SET estado = 'libre' WHERE id = $idHabitacion")) {
        registrarEvento($conexion, 'Habitación liberada', 'La habitación #' . $idHabitacion . ' fue marcada como libre.', null, $idHabitacion, $_SESSION['admin_usuario'] ?? 'Administrador');
        $mensaje = "<div class='rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-800 mb-6'>Habitación #$idHabitacion marcada como libre.</div>";
    }
}

// Gestionar acciones del Administrador (Aceptar o Rechazar)
if (isset($_GET['accion']) && isset($_GET['id'])) {
    $id_reserva = intval($_GET['id']);
    $accion = $_GET['accion'];

    $res_info = $conexion->query("SELECT id_habitacion, nombre, apellido, dia, reserva_durante FROM reserva WHERE id = $id_reserva");
    if ($res_info && $row = $res_info->fetch_assoc()) {
        $id_hab = $row['id_habitacion'];

        if ($accion == 'aceptar') {
            $conexion->query("UPDATE pagos SET estado = 'pagado', fecha_de_pago = NOW() WHERE id_reserva = $id_reserva");
            registrarEvento($conexion, 'Reserva aprobada', 'Se aprobó la reserva de ' . $row['nombre'] . ' ' . $row['apellido'] . ', habitación #' . $id_hab . ', entrada ' . $row['dia'] . '.', $id_reserva, $id_hab, $_SESSION['admin_usuario'] ?? 'Administrador');
            $mensaje = "<div class='bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-lg mb-6'>Reserva #$id_reserva aceptada correctamente.</div>";
        } elseif ($accion == 'rechazar') {
            registrarEvento($conexion, 'Reserva cancelada', 'Se canceló/rechazó la reserva de ' . $row['nombre'] . ' ' . $row['apellido'] . ', habitación #' . $id_hab . ', entrada ' . $row['dia'] . ' por ' . $row['reserva_durante'] . ' noche(s).', $id_reserva, $id_hab, $_SESSION['admin_usuario'] ?? 'Administrador');
            $conexion->query("UPDATE habitaciones SET estado = 'libre' WHERE id = $id_hab");
            $conexion->query("DELETE FROM pagos WHERE id_reserva = $id_reserva");
            $conexion->query("DELETE FROM reserva WHERE id = $id_reserva");
            $mensaje = "<div class='bg-amber-100 border border-amber-400 text-amber-800 px-4 py-3 rounded-lg mb-6'>Reserva #$id_reserva rechazada y habitación liberada.</div>";
        }
    }
}

// Obtener listado de reservas
$sql_gestion = "SELECT r.*, h.tamano, h.piso, p.estado AS estado_pago, p.cantidad, p.id_pago 
                FROM reserva r 
                JOIN habitaciones h ON r.id_habitacion = h.id 
                LEFT JOIN pagos p ON r.id = p.id_reserva
                ORDER BY r.id DESC";
$resultado = $conexion->query($sql_gestion);
$totalHabitaciones = (int)($conexion->query("SELECT COUNT(*) AS total FROM habitaciones")->fetch_assoc()['total'] ?? 0);
$habitacionesOcupadas = (int)($conexion->query("SELECT COUNT(*) AS total FROM habitaciones WHERE estado = 'ocupada'")->fetch_assoc()['total'] ?? 0);
$reservasTotal = (int)($conexion->query("SELECT COUNT(*) AS total FROM reserva")->fetch_assoc()['total'] ?? 0);
$ingresosTotal = (float)($conexion->query("SELECT COALESCE(SUM(cantidad),0) AS total FROM pagos WHERE estado = 'pagado'")->fetch_assoc()['total'] ?? 0);
$reservasPorTipo = [];
$graficaTipo = $conexion->query("SELECT h.tamano, COUNT(*) AS total FROM reserva r JOIN habitaciones h ON r.id_habitacion = h.id GROUP BY h.tamano");
if ($graficaTipo) while ($fila = $graficaTipo->fetch_assoc()) $reservasPorTipo[] = $fila;
$ingresosPorMes = [];
$graficaMes = $conexion->query("SELECT DATE_FORMAT(fecha_de_pago, '%Y-%m') AS mes, SUM(cantidad) AS total FROM pagos WHERE estado = 'pagado' AND fecha_de_pago IS NOT NULL GROUP BY DATE_FORMAT(fecha_de_pago, '%Y-%m') ORDER BY mes DESC LIMIT 6");
if ($graficaMes) while ($fila = $graficaMes->fetch_assoc()) $ingresosPorMes[] = $fila;
usort($ingresosPorMes, function ($a, $b) { return strcmp($a['mes'], $b['mes']); });
$habitacionesOcupadasLista = $conexion->query("SELECT id, tamano, piso FROM habitaciones WHERE estado = 'ocupada' ORDER BY id");
$historialReciente = $conexion->query("SELECT * FROM historial_admin ORDER BY creado_en DESC, id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Grand Palace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        @media (max-width: 640px) {
            .admin-nav-inner { flex-direction: column; align-items: stretch; gap: 1rem; }
            .admin-nav-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
            .admin-nav-actions > * { flex: 1 1 auto; text-align: center; }
            .admin-main { padding-left: 1rem; padding-right: 1rem; padding-top: 1.5rem; }
            .admin-table { min-width: 900px; }
            .dashboard-title { font-size: 1.6rem; line-height: 1.2; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800">

    <!-- Topbar Admin -->
    <nav class="bg-slate-900 text-white shadow-md">
        <div class="admin-nav-inner max-w-7xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <i class="fas fa-user-shield text-amber-400 text-2xl"></i>
                <span class="text-xl font-bold">Grand Palace <span class="text-slate-400 font-normal">/ Administración</span></span>
            </div>
            <div class="admin-nav-actions flex items-center gap-4">
                <span class="text-xs text-slate-400">Usuario: <strong class="text-amber-400"><?php echo htmlspecialchars($_SESSION['admin_usuario']); ?></strong></span>
                <a href="index.php" target="_blank" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-1.5 rounded-lg transition">
                    <i class="fas fa-globe mr-1"></i> Sitio Web
                </a>
                <a href="admin.php?logout=1" class="text-xs bg-rose-600 hover:bg-rose-700 text-white px-3 py-1.5 rounded-lg font-semibold transition">
                    <i class="fas fa-sign-out-alt mr-1"></i> Salir
                </a>
            </div>
        </div>
    </nav>

    <main class="admin-main max-w-7xl mx-auto px-6 py-10">
        
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="dashboard-title text-3xl font-bold text-slate-900">Panel de administración</h1>
                <p class="text-slate-500 text-sm mt-1">Controla las reservas, habitaciones e imágenes de tu hotel.</p>
            </div>
        </div>

        <?php echo $mensaje; ?>

        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
            <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5"><div class="flex justify-between"><span class="text-sm text-slate-500">Reservas registradas</span><i class="fas fa-calendar-check text-indigo-500"></i></div><div class="text-3xl font-bold mt-3"><?php echo $reservasTotal; ?></div><div class="text-xs text-slate-400 mt-1">Solicitudes en el sistema</div></div>
            <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5"><div class="flex justify-between"><span class="text-sm text-slate-500">Ingresos confirmados</span><i class="fas fa-coins text-emerald-500"></i></div><div class="text-3xl font-bold mt-3">$<?php echo number_format($ingresosTotal, 0); ?></div><div class="text-xs text-slate-400 mt-1">Pagos marcados como pagados · MXN</div></div>
            <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5"><div class="flex justify-between"><span class="text-sm text-slate-500">Habitaciones ocupadas</span><i class="fas fa-bed text-amber-500"></i></div><div class="text-3xl font-bold mt-3"><?php echo $habitacionesOcupadas; ?> <span class="text-base text-slate-400 font-medium">/ <?php echo $totalHabitaciones; ?></span></div><div class="text-xs text-slate-400 mt-1">Estado actual de ocupación</div></div>
            <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5"><div class="flex justify-between"><span class="text-sm text-slate-500">Habitaciones libres</span><i class="fas fa-door-open text-sky-500"></i></div><div class="text-3xl font-bold mt-3"><?php echo max(0, $totalHabitaciones - $habitacionesOcupadas); ?></div><div class="text-xs text-slate-400 mt-1">Disponibles para huéspedes</div></div>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6"><h2 class="font-bold text-slate-900 mb-1">Reservas por tipo</h2><p class="text-xs text-slate-400 mb-4">Habitaciones más solicitadas</p><div class="h-64"><canvas id="graficaTipos"></canvas></div></div>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6"><h2 class="font-bold text-slate-900 mb-1">Ingresos por mes</h2><p class="text-xs text-slate-400 mb-4">Pagos confirmados · últimos meses disponibles</p><div class="h-64"><canvas id="graficaIngresos"></canvas></div></div>
        </section>

        <section class="grid grid-cols-1 xl:grid-cols-2 gap-5 mb-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h2 class="font-bold text-slate-900">Liberar habitaciones</h2><p class="text-sm text-slate-500 mt-1 mb-4">Marca como libre una habitación ocupada para que vuelva a estar disponible.</p>
                <?php if ($habitacionesOcupadasLista && $habitacionesOcupadasLista->num_rows > 0) { ?>
                    <div class="space-y-3">
                    <?php while ($habOcupada = $habitacionesOcupadasLista->fetch_assoc()) { ?>
                        <form method="POST" class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 border border-slate-100 px-4 py-3">
                            <span class="text-sm font-medium">Habitación #<?php echo (int)$habOcupada['id']; ?> · <?php echo htmlspecialchars($habOcupada['tamano']); ?> · Piso <?php echo (int)$habOcupada['piso']; ?></span>
                            <input type="hidden" name="id_habitacion" value="<?php echo (int)$habOcupada['id']; ?>">
                            <button name="liberar_habitacion" class="shrink-0 bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-2 rounded-lg text-xs font-semibold"><i class="fas fa-unlock mr-1"></i>Liberar</button>
                        </form>
                    <?php } ?>
                    </div>
                <?php } else { ?><div class="rounded-xl bg-emerald-50 text-emerald-700 p-4 text-sm">Todas las habitaciones están libres.</div><?php } ?>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h2 class="font-bold text-slate-900">Contenido del sitio</h2><p class="text-sm text-slate-500 mt-1 mb-4">Edita las imágenes y las tarifas por noche. Los cambios se reflejan en el sitio y en el formulario de reserva. No repitas una URL entre habitaciones con precios distintos.</p>
                <form method="POST" class="space-y-3">
                    <label class="block text-xs font-semibold text-slate-600">Imagen principal (portada)
                        <input type="url" name="hero" required value="<?php echo htmlspecialchars($contenidoSitio['hero'], ENT_QUOTES, 'UTF-8'); ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-400 outline-none">
                    </label>
                    <?php foreach ($imagenesPredeterminadas as $tipo => $url) { ?>
                    <label class="block text-xs font-semibold text-slate-600">Habitación <?php echo htmlspecialchars(ucwords($tipo)); ?>
                        <input type="url" name="habitaciones[<?php echo htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8'); ?>]" required value="<?php echo htmlspecialchars($contenidoSitio['habitaciones'][$tipo], ENT_QUOTES, 'UTF-8'); ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-400 outline-none">
                    </label>
                    <?php } ?>
                    <div class="border-t border-slate-100 pt-4 mt-4">
                        <h3 class="text-sm font-bold text-slate-800 mb-1">Precio por noche (MXN)</h3>
                        <p class="text-xs text-slate-500 mb-3">Se usa para mostrar la tarifa y calcular el total de las nuevas reservaciones.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <?php foreach ($preciosPredeterminados as $tipo => $precioBase) { ?>
                            <label class="block text-xs font-semibold text-slate-600"><?php echo htmlspecialchars(ucwords($tipo)); ?>
                                <input type="number" name="precios[<?php echo htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8'); ?>]" min="0" step="0.01" required value="<?php echo htmlspecialchars((string)$contenidoSitio['precios'][$tipo], ENT_QUOTES, 'UTF-8'); ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-400 outline-none">
                            </label>
                            <?php } ?>
                        </div>
                    </div>
                    <button name="guardar_imagenes" class="bg-slate-900 hover:bg-amber-500 hover:text-slate-900 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition"><i class="fas fa-save mr-2"></i>Guardar cambios</button>
                </form>
            </div>
        </section>

        <!-- Tabla de Control -->
        <div class="mb-4"><h2 class="text-xl font-bold text-slate-900">Reservas de clientes</h2><p class="text-sm text-slate-500">Acepta o rechaza las solicitudes recibidas.</p></div>
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-200">
            <div class="overflow-x-auto">
                <table class="admin-table w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-xs uppercase tracking-wider">
                            <th class="p-4">ID</th>
                            <th class="p-4">Cliente</th>
                            <th class="p-4">Fecha Entrada</th>
                            <th class="p-4">Habitación</th>
                            <th class="p-4">Estancia</th>
                            <th class="p-4">Contacto</th>
                            <th class="p-4">Total / Estado Pago</th>
                            <th class="p-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <?php if ($resultado && $resultado->num_rows > 0) {
                            while ($row = $resultado->fetch_assoc()) { ?>
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="p-4 font-bold text-slate-900">#<?php echo $row['id']; ?></td>
                                    <td class="p-4 font-semibold text-slate-800"><?php echo htmlspecialchars($row['nombre'] . " " . $row['apellido']); ?></td>
                                    <td class="p-4 text-slate-600"><?php echo $row['dia']; ?></td>
                                    <td class="p-4">
                                        <span class="bg-slate-100 px-2 py-1 rounded text-xs font-medium border">
                                            Hab. #<?php echo $row['id_habitacion']; ?> (<?php echo $row['tamano']; ?>, Piso <?php echo $row['piso']; ?>)
                                        </span>
                                    </td>
                                    <td class="p-4 text-slate-600"><?php echo $row['reserva_durante']; ?> días</td>
                                    <td class="p-4 text-xs text-slate-500">
                                        <div><?php echo htmlspecialchars($row['correo_electronico']); ?></div>
                                        <div><?php echo htmlspecialchars($row['telefono']); ?></div>
                                    </td>
                                    <td class="p-4">
                                        <div class="font-bold text-slate-900">$<?php echo number_format($row['cantidad'], 2); ?></div>
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full <?php echo ($row['estado_pago'] == 'pagado') ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'; ?>">
                                            <?php echo ucfirst($row['estado_pago']); ?>
                                        </span>
                                    </td>
                                    <td class="p-4 text-center space-x-2">
                                        <?php if ($row['estado_pago'] == 'pendiente') { ?>
                                            <a href="admin.php?accion=aceptar&id=<?php echo $row['id']; ?>" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                <i class="fas fa-check mr-1"></i> Aceptar
                                            </a>
                                        <?php } else { ?>
                                            <span class="text-xs text-emerald-600 font-semibold mr-2"><i class="fas fa-check-circle"></i> Aprobada</span>
                                        <?php } ?>
                                        <a href="admin.php?accion=rechazar&id=<?php echo $row['id']; ?>" onclick="return confirm('¿Estás seguro de rechazar esta reserva?');" class="inline-block bg-rose-600 hover:bg-rose-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                            <i class="fas fa-times mr-1"></i> Rechazar
                                        </a>
                                    </td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="8" class="p-8 text-center text-slate-400">
                                    <i class="fas fa-folder-open text-4xl mb-2 block"></i>
                                    No hay reservas registradas.
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <section class="mt-10" aria-labelledby="historial-titulo">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 mb-4">
                <div>
                    <h2 id="historial-titulo" class="text-xl font-bold text-slate-900">Historial de actividad</h2>
                    <p class="text-sm text-slate-500">Reservas recibidas, aprobaciones, cancelaciones y cambios del panel.</p>
                </div>
                <span class="text-xs text-slate-400">Historial completo</span>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm divide-y divide-slate-100 overflow-hidden">
                <?php if ($historialReciente && $historialReciente->num_rows > 0) {
                    while ($evento = $historialReciente->fetch_assoc()) {
                        $esCancelacion = stripos($evento['accion'], 'cancel') !== false;
                        $esAprobacion = stripos($evento['accion'], 'aprob') !== false;
                        $colorIcono = $esCancelacion ? 'bg-rose-100 text-rose-700' : ($esAprobacion ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700');
                        $icono = $esCancelacion ? 'fa-ban' : ($esAprobacion ? 'fa-check' : 'fa-clock-rotate-left');
                ?>
                    <article class="p-4 sm:p-5 flex items-start gap-3 sm:gap-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 <?php echo $colorIcono; ?>"><i class="fas <?php echo $icono; ?>"></i></div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                <h3 class="font-semibold text-slate-900"><?php echo htmlspecialchars($evento['accion']); ?></h3>
                                <time class="text-xs text-slate-400"><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($evento['creado_en']))); ?></time>
                            </div>
                            <p class="text-sm text-slate-600 mt-1"><?php echo htmlspecialchars($evento['descripcion']); ?></p>
                            <p class="text-xs text-slate-400 mt-2">Por <?php echo htmlspecialchars($evento['realizado_por']); ?><?php if ($evento['id_reserva']) { ?> · Reserva #<?php echo (int)$evento['id_reserva']; ?><?php } ?><?php if ($evento['id_habitacion']) { ?> · Habitación #<?php echo (int)$evento['id_habitacion']; ?><?php } ?></p>
                        </div>
                    </article>
                <?php }
                } else { ?>
                    <div class="p-10 text-center text-slate-400"><i class="fas fa-clock-rotate-left text-3xl mb-3 block"></i>Aún no hay movimientos en el historial.</div>
                <?php } ?>
            </div>
        </section>

    </main>

    <script>
        const datosTipos = <?php echo json_encode($reservasPorTipo, JSON_UNESCAPED_UNICODE); ?>;
        const datosIngresos = <?php echo json_encode($ingresosPorMes, JSON_UNESCAPED_UNICODE); ?>;
        new Chart(document.getElementById('graficaTipos'), {type: 'doughnut', data: {labels: datosTipos.map(x => x.tamano), datasets: [{data: datosTipos.map(x => Number(x.total)), backgroundColor: ['#f59e0b','#6366f1','#10b981','#0ea5e9','#f43f5e','#8b5cf6'], borderWidth: 0}]}, options: {maintainAspectRatio: false, plugins: {legend: {position: 'bottom'}}}});
        new Chart(document.getElementById('graficaIngresos'), {type: 'bar', data: {labels: datosIngresos.map(x => x.mes), datasets: [{label: 'Ingresos MXN', data: datosIngresos.map(x => Number(x.total)), backgroundColor: '#f59e0b', borderRadius: 8}]}, options: {maintainAspectRatio: false, scales: {y: {beginAtZero: true}}, plugins: {legend: {display: false}}}});
    </script>

</body>
</html>
