<?php
include 'conexion.php';
$contenidoSitio = [];
$archivoContenido = __DIR__ . '/contenido.json';
if (is_file($archivoContenido)) {
    $contenidoSitio = json_decode(file_get_contents($archivoContenido), true) ?: [];
}

$mensaje = "";

// Función para definir precios fijos según el tamaño de la habitación
function obtenerPrecioPorTipo($tamano) {
    global $contenidoSitio;
    $clave = strtolower(trim($tamano));
    if (isset($contenidoSitio['precios'][$clave]) && is_numeric($contenidoSitio['precios'][$clave])) {
        return (float)$contenidoSitio['precios'][$clave];
    }
    switch (strtolower(trim($tamano))) {
        case 'individual': return 600.00;
        case 'doble': return 950.00;
        case 'triple': return 1400.00;
        case 'suite': return 2500.00;
        case 'suite presidencial': return 4500.00;
        default: return 800.00;
    }
}

// Fotografías ilustrativas según el tipo de habitación.
function obtenerImagenHabitacion($tamano) {
    global $contenidoSitio;
    $clave = strtolower(trim($tamano));
    if (!empty($contenidoSitio['habitaciones'][$clave])) {
        return $contenidoSitio['habitaciones'][$clave];
    }
    switch (strtolower(trim($tamano))) {
        case 'individual': return 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=900&q=85';
        case 'doble': return 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=85';
        case 'triple': return 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=900&q=85';
        case 'suite': return 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=900&q=85';
        case 'suite presidencial': return 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=900&q=85';
        default: return 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=900&q=85';
    }
}

require_once 'historial.php';
inicializarHistorial($conexion);

// Procesar la reserva del cliente
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar_reserva'])) {
    $nombreIngresado = trim($_POST['nombre'] ?? '');
    $apellidoIngresado = trim($_POST['apellido'] ?? '');
    $diaIngresado = trim($_POST['dia'] ?? '');
    $habitacionIngresada = trim($_POST['id_habitacion'] ?? '');
    $duracionIngresada = trim($_POST['reserva_durante'] ?? '');
    $correoIngresado = trim($_POST['correo_electronico'] ?? '');
    $telefonoIngresado = trim($_POST['telefono'] ?? '');

    $faltanDatos = $nombreIngresado === '' || $apellidoIngresado === '' || $diaIngresado === '' ||
        $habitacionIngresada === '' || $duracionIngresada === '' || $correoIngresado === '' || $telefonoIngresado === '';
    if ($faltanDatos) {
        $mensaje = "<div class='bg-rose-100 border border-rose-400 text-rose-700 px-4 py-3 rounded-lg shadow-md mb-6'>No se puede enviar la reserva porque faltan datos. Compruebe y vuelva a intentar.</div>";
    } else {
    $nombre = $conexion->real_escape_string($nombreIngresado);
    $apellido = $conexion->real_escape_string($apellidoIngresado);
    $dia = $conexion->real_escape_string($diaIngresado);
    $id_habitacion = intval($habitacionIngresada);
    $reserva_durante = intval($duracionIngresada);
    $correo = $conexion->real_escape_string($correoIngresado);
    $telefono = $conexion->real_escape_string($telefonoIngresado);
    $reserva_durante = max(1, $reserva_durante);

    // Obtener información de la habitación para calcular el precio fijo
    $query_hab = $conexion->query("SELECT tamano, estado FROM habitaciones WHERE id = $id_habitacion");
    if ($query_hab && $row_hab = $query_hab->fetch_assoc()) {
        $fin_estancia = date('Y-m-d', strtotime($dia . ' +' . $reserva_durante . ' days'));
        $consulta_conflicto = $conexion->query("SELECT id FROM reserva WHERE id_habitacion = $id_habitacion AND dia < '$fin_estancia' AND DATE_ADD(dia, INTERVAL reserva_durante DAY) > '$dia' LIMIT 1");
        if ($consulta_conflicto && $consulta_conflicto->num_rows > 0) {
            $mensaje = "<div class='bg-rose-100 border border-rose-400 text-rose-700 px-4 py-3 rounded-lg shadow-md mb-6'>Esa habitación ya está reservada en esas fechas. Elige otras fechas o una habitación diferente.</div>";
        } else {
            $precio_noche = obtenerPrecioPorTipo($row_hab['tamano']);
            $cantidad_total = $precio_noche * $reserva_durante;

            // Insertar reserva
            $sql_reserva = "INSERT INTO reserva (nombre, apellido, dia, id_habitacion, reserva_durante, correo_electronico, telefono) 
                            VALUES ('$nombre', '$apellido', '$dia', $id_habitacion, $reserva_durante, '$correo', '$telefono')";

            if ($conexion->query($sql_reserva) === TRUE) {
                $id_reserva_creada = $conexion->insert_id;

                // Registrar pago pendiente asociado a la reserva
                $sql_pago = "INSERT INTO pagos (id_reserva, estado, cantidad, metodo) 
                             VALUES ($id_reserva_creada, 'pendiente', $cantidad_total, 'Tarjeta / Efectivo')";
                $conexion->query($sql_pago);
                registrarEvento($conexion, 'Reserva solicitada', 'Solicitud recibida para ' . $nombreIngresado . ' ' . $apellidoIngresado . ', habitación #' . $id_habitacion . ', entrada ' . $dia . ', ' . $reserva_durante . ' noche(s).', $id_reserva_creada, $id_habitacion, 'Cliente');

                $mensaje = "<div class='bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-lg shadow-md mb-6'>¡Solicitud de reserva enviada con éxito! Un administrador la revisará y aprobará pronto. Costo total estimado: $$cantidad_total MXN.</div>";
            } else {
                $mensaje = "<div class='bg-rose-100 border border-rose-400 text-rose-700 px-4 py-3 rounded-lg shadow-md mb-6'>Error al registrar: " . $conexion->error . "</div>";
            }
        }
    }
    }
}

// Obtener todas las habitaciones para mostrarlas al usuario con su estado
$todas_habitaciones = $conexion->query("SELECT * FROM habitaciones ORDER BY id ASC");
$habitaciones_libres = $conexion->query("SELECT * FROM habitaciones WHERE estado = 'libre' ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Habitaciones - Grand Palace Hotel & Resort</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-serif-title { font-family: 'Playfair Display', serif; }
        .hero-bg {
            background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('<?php echo htmlspecialchars($contenidoSitio['hero'] ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1920&q=80', ENT_QUOTES, 'UTF-8'); ?>');
            background-size: cover;
            background-position: center;
        }
        @media (max-width: 640px) {
            .site-nav-inner { flex-direction: column; align-items: stretch; gap: 1rem; }
            .site-nav-links { flex-wrap: wrap; justify-content: center; gap: .75rem 1rem; font-size: .72rem; }
            .site-nav-links a { white-space: nowrap; }
            .hero-bg { min-height: 390px; height: auto; padding-top: 3.5rem; padding-bottom: 3.5rem; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <!-- Navbar -->
    <nav class="bg-slate-900 text-white sticky top-0 z-50 shadow-lg">
        <div class="site-nav-inner max-w-7xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <i class="fas fa-hotel text-amber-400 text-3xl"></i>
                <span class="font-serif-title text-2xl font-bold tracking-wide">Grand Palace</span>
            </div>
            <div class="site-nav-links flex space-x-6 text-sm uppercase tracking-wider font-semibold items-center">
                <a href="index.php" class="hover:text-amber-400 transition">Inicio</a>
                <a href="habitaciones.php#habitaciones" class="text-amber-400">Habitaciones</a>
                <a href="galeria.php" class="hover:text-amber-400 transition">Galería</a>
                <a href="habitaciones.php#reservar" class="hover:text-amber-400 transition">Reservar</a>
                <a href="admin.php" target="_blank" class="bg-amber-500 text-slate-900 px-4 py-2 rounded-lg hover:bg-amber-400 transition"><i class="fas fa-lock mr-1"></i> Admin</a>
            </div>
        </div>
    </nav>

    <!-- Sección de Estado de Habitaciones en Tiempo Real -->
    <section id="habitaciones" class="max-w-7xl mx-auto px-6 py-16">
        <div class="text-center mb-12">
            <span class="text-amber-600 font-semibold text-sm uppercase tracking-wider">Disponibilidad</span>
            <h2 class="font-serif-title text-3xl md:text-4xl font-bold text-slate-900 mt-1">Nuestras Habitaciones</h2>
            <p class="text-slate-500 mt-2">Consulta habitaciones y tarifas; la disponibilidad depende de las fechas de tu estancia.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php while ($hab = $todas_habitaciones->fetch_assoc()) { 
                $precio = obtenerPrecioPorTipo($hab['tamano']);
                $esPremium = ($precio >= 2500);
                $imagenHabitacion = obtenerImagenHabitacion($hab['tamano']);
            ?>
                <a href="detalle_habitacion.php?id=<?php echo (int)$hab['id']; ?>" class="bg-white rounded-2xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden border <?php echo $esPremium ? 'border-amber-300 ring-1 ring-amber-200' : 'border-slate-200'; ?> flex flex-col justify-between cursor-pointer hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-amber-500" aria-label="Ver detalles de habitación <?php echo (int)$hab['id']; ?>">
                    <div class="relative h-52 overflow-hidden <?php echo $esPremium ? 'bg-amber-100' : 'bg-slate-100'; ?>">
                        <img src="<?php echo htmlspecialchars($imagenHabitacion, ENT_QUOTES, 'UTF-8'); ?>" alt="Interior de habitación <?php echo htmlspecialchars($hab['tamano'], ENT_QUOTES, 'UTF-8'); ?>" class="w-full h-full object-cover transition duration-500 hover:scale-105" loading="lazy">
                        <?php if ($esPremium) { ?>
                            <span class="absolute top-3 left-3 rounded-full bg-amber-400 text-slate-900 px-3 py-1 text-xs font-bold uppercase tracking-wider shadow"><i class="fas fa-crown mr-1"></i>Experiencia premium</span>
                        <?php } ?>
                    </div>
                    <div class="p-5 <?php echo $esPremium ? 'bg-gradient-to-b from-amber-50 to-white' : ''; ?>">
                        <div class="flex justify-between items-start mb-4">
                            <span class="font-bold text-lg text-slate-900">Habitación #<?php echo $hab['id']; ?></span>
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800">
                                <i class="fas fa-calendar-check mr-1"></i>Disponibilidad por fecha
                            </span>
                        </div>
                        <p class="text-slate-600 font-medium mb-1"><i class="fas fa-bed text-amber-500 mr-2"></i><?php echo $hab['tamano']; ?></p>
                        <p class="text-slate-500 text-sm mb-4"><i class="fas fa-building text-slate-400 mr-2"></i>Piso <?php echo $hab['piso']; ?></p>
                        <div class="border-t border-slate-100 pt-4 mt-2">
                            <span class="text-xs text-slate-400 uppercase tracking-wider block">Precio por noche</span>
                            <span class="text-xl font-bold text-slate-900">$<?php echo number_format($precio, 2); ?> <span class="text-xs font-normal text-slate-500">MXN</span></span>
                        </div>
                    </div>
                </a>
            <?php } ?>
        </div>
    </section>

    <!-- Sección de Formulario de Reserva -->
    <section id="reservar" class="max-w-4xl mx-auto px-6 py-12">
        <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12 border border-slate-100">
            <div class="text-center mb-8">
                <h2 class="font-serif-title text-3xl font-bold text-slate-900">Formulario de Reserva</h2>
                <p class="text-slate-500 text-sm mt-1">Elige tus fechas para consultar disponibilidad y completa tus datos.</p>
            </div>

            <?php echo $mensaje; ?>

            <form id="formReserva" action="habitaciones.php#reservar" method="POST" class="space-y-6" novalidate>
                <div id="mensajeDatosIncompletos" class="hidden bg-rose-100 border border-rose-400 text-rose-700 px-4 py-3 rounded-lg shadow-md" role="alert">No se puede enviar la reserva porque faltan datos. Compruebe y vuelva a intentar.</div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nombre</label>
                        <input type="text" name="nombre" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Apellido</label>
                        <input type="text" name="apellido" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Fecha de Entrada</label>
                        <input type="date" name="dia" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Días de Estancia</label>
                        <input type="number" name="reserva_durante" min="1" value="1" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Habitación Disponible</label>
                    <select id="id_habitacion" name="id_habitacion" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none bg-white">
                        <option value="">-- Seleccionar una habitación libre --</option>
                        <?php 
                        // Reiniciar puntero o consulta para selector
                        $libres_select = $conexion->query("SELECT * FROM habitaciones ORDER BY id ASC");
                        while ($hab = $libres_select->fetch_assoc()) { 
                            $precio = obtenerPrecioPorTipo($hab['tamano']);
                        ?>
                            <option data-room-option value="<?php echo $hab['id']; ?>" <?php echo (isset($_GET['id_habitacion']) && (int)$_GET['id_habitacion'] === (int)$hab['id']) ? 'selected' : ''; ?>>
                                Habitación #<?php echo $hab['id']; ?> - <?php echo $hab['tamano']; ?> (Piso <?php echo $hab['piso']; ?>) - $<?php echo number_format($precio, 2); ?>/noche
                            </option>
                        <?php } ?>
                    </select>
                    <p id="availability_hint" class="text-xs text-slate-500 mt-2">Elige fecha y duración para consultar habitaciones disponibles en esas fechas.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Correo Electrónico</label>
                        <input type="email" name="correo_electronico" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Teléfono</label>
                        <input type="tel" name="telefono" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                </div>

                <button type="submit" name="registrar_reserva" class="w-full bg-slate-900 hover:bg-amber-500 hover:text-slate-900 text-white font-bold py-3.5 rounded-lg shadow-lg transition">
                    Enviar Solicitud de Reserva
                </button>
            </form>
        </div>
    </section>

    <footer class="bg-slate-900 text-slate-400 py-8 text-center text-sm border-t border-slate-800 mt-16">
        <p>&copy; <?php echo date("Y"); ?> Grand Palace Hotel. Todos los derechos reservados.</p>
    </footer>

    <script>
        const selectorHabitacion = document.getElementById('id_habitacion');
        const formularioReserva = document.getElementById('formReserva');
        const mensajeDatosIncompletos = document.getElementById('mensajeDatosIncompletos');
        const campoFecha = document.querySelector('[name="dia"]');
        const campoDuracion = document.querySelector('[name="reserva_durante"]');
        const mensajeDisponibilidad = document.getElementById('availability_hint');
        let consultaDisponibilidad;

        formularioReserva.addEventListener('submit', (evento) => {
            const camposObligatorios = formularioReserva.querySelectorAll('[required]');
            const hayDatosFaltantes = Array.from(camposObligatorios).some((campo) => !campo.value.trim());
            if (hayDatosFaltantes) {
                evento.preventDefault();
                mensajeDatosIncompletos.classList.remove('hidden');
                mensajeDatosIncompletos.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                mensajeDatosIncompletos.classList.add('hidden');
            }
        });

        async function actualizarDisponibilidad() {
            if (!campoFecha.value || !campoDuracion.value || Number(campoDuracion.value) < 1) {
                selectorHabitacion.querySelectorAll('[data-room-option]').forEach((opcion) => opcion.disabled = false);
                mensajeDisponibilidad.textContent = 'Elige fecha y duración para consultar habitaciones disponibles en esas fechas.';
                return;
            }
            if (consultaDisponibilidad) consultaDisponibilidad.abort();
            consultaDisponibilidad = new AbortController();
            mensajeDisponibilidad.textContent = 'Consultando disponibilidad…';
            try {
                const respuesta = await fetch(`disponibilidad.php?dia=${encodeURIComponent(campoFecha.value)}&duracion=${encodeURIComponent(campoDuracion.value)}`, {signal: consultaDisponibilidad.signal});
                const habitaciones = await respuesta.json();
                if (!Array.isArray(habitaciones)) throw new Error('No fue posible consultar la disponibilidad.');
                const idsDisponibles = new Set(habitaciones.map((habitacion) => String(habitacion.id)));
                selectorHabitacion.querySelectorAll('[data-room-option]').forEach((opcion) => opcion.disabled = !idsDisponibles.has(opcion.value));
                if (selectorHabitacion.selectedOptions.length && selectorHabitacion.selectedOptions[0].disabled) {
                    selectorHabitacion.value = '';
                }
                mensajeDisponibilidad.textContent = habitaciones.length
                    ? `${habitaciones.length} habitación(es) disponible(s) para las fechas elegidas.`
                    : 'No hay habitaciones disponibles para esas fechas. Prueba con otras fechas.';
            } catch (error) {
                if (error.name !== 'AbortError') mensajeDisponibilidad.textContent = 'No se pudo consultar la disponibilidad. Se confirmará al enviar la solicitud.';
            }
        }
        campoFecha.addEventListener('change', actualizarDisponibilidad);
        campoFecha.addEventListener('input', actualizarDisponibilidad);
        campoDuracion.addEventListener('change', actualizarDisponibilidad);
        campoDuracion.addEventListener('input', actualizarDisponibilidad);

    </script>

</body>
</html>
