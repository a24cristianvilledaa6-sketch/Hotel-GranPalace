<?php
include 'conexion.php';
$contenidoSitio = is_file(__DIR__ . '/contenido.json') ? (json_decode(file_get_contents(__DIR__ . '/contenido.json'), true) ?: []) : [];
$idHabitacion = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$stmt = $conexion->prepare('SELECT id, tamano, piso FROM habitaciones WHERE id = ?');
$stmt->bind_param('i', $idHabitacion);
$stmt->execute();
$habitacion = $stmt->get_result()->fetch_assoc();
if (!$habitacion) {
    header('Location: habitaciones.php');
    exit;
}

$tipo = strtolower(trim($habitacion['tamano']));
$preciosBase = ['individual' => 600, 'doble' => 950, 'triple' => 1400, 'suite' => 2500, 'suite presidencial' => 4500];
$precio = (float)($contenidoSitio['precios'][$tipo] ?? $preciosBase[$tipo] ?? 800);
$imagenesBase = [
    'individual' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1200&q=85',
    'doble' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1200&q=85',
    'triple' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=85',
    'suite' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=85',
    'suite presidencial' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=85'
];
$imagenPrincipal = $contenidoSitio['habitaciones'][$tipo] ?? $imagenesBase[$tipo] ?? $imagenesBase['individual'];
$imagenesPorTipo = [
    'individual' => [
        'https://images.trvl-media.com/lodging/3000000/2540000/2538300/2538236/78e5ea37.jpg?impolicy=resizecrop&ra=fill&rh=575&rw=575',
        'https://images.unsplash.com/photo-1617104678098-de229db51175?auto=format&fit=crop&w=900&q=85',
        'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=900&q=85'
    ],
    'doble' => [
        'https://images.trvl-media.com/lodging/3000000/2910000/2900200/2900162/16870709.jpg?impolicy=resizecrop&ra=fill&rh=575&rw=575',
        'https://images.trvl-media.com/lodging/45000000/44520000/44520000/44519933/3d1b1ffa.jpg?impolicy=resizecrop&ra=fill&rh=575&rw=575',
        'https://images.trvl-media.com/lodging/3000000/2910000/2908800/2908787/61c6d3b1.jpg?h=800&impolicy=fcrop&quality=medium&w=1200'
    ],
    'triple' => [
        'https://images.trvl-media.com/lodging/2000000/1180000/1170700/1170683/c551d2f9.jpg?impolicy=resizecrop&ra=fill&rh=575&rw=575',
        'https://res.klook.com/klook-hotel/image/upload/fl_lossy.progressive%2Cw_1200%2Ch_630%2Cc_fill%2Cq_85/travelapi/8000000/7740000/7737400/7737355/a742a699_z.jpg',
        'https://images.trvl-media.com/lodging/7000000/6460000/6457600/6457589/f722eb7b.jpg?impolicy=resizecrop&ra=fill&rh=575&rw=575'
    ],
    'suite' => [
        'https://cf.bstatic.com/xdata/images/hotel/max1024x768/434121446.jpg?k=1e4a18faa2d4518b211393562516cc083a81cb199492705ea8d8a808ab14c9ed&o=',
        'https://www.muthuhotelsmgm.com/uploads/photo-gallery/191670059602f949db8ce885468a7c9ca94d1a87b15f.jpg',
        'https://cf.bstatic.com/xdata/images/hotel/max1024x768/107657030.jpg?k=7ca71cb5509198ba9b13cf83af61ca77f1dc2b21a42288baa0920f06c946f035&o='
    ],
    'suite presidencial' => [
        'https://venuewise.com/upload/venue/gallery/2024/09/14/481764666_66e5aca6885a9.webp',
        'https://ik.imagekit.io/tvlk/generic-asset/TzEv3ZUmG4-4Dz22hvmO9NUDzw1DGCIdWl4oPtKumOg%3D/lodging/5000000/4950000/4942800/4942760/051db86f_z.jpg?_src=imagekit&tr=c-at_max%2Ch-720%2Cq-40%2Cw-1280',
        'https://hoteldesigns.net/wp-content/uploads/2016/05/Anawratha-Suite_01b.jpg'
    ]
];
$imagenesExtra = $imagenesPorTipo[$tipo] ?? $imagenesPorTipo['individual'];
$etiquetasFotosPorTipo = [
    'individual' => ['Baño', 'Detalle de la habitación', 'Área de descanso'],
    'doble' => ['Camas y espacio', 'Baño', 'Zona de descanso'],
    'triple' => ['Habitación para tres', 'Área de camas', 'Baño'],
    'suite' => ['Baño', 'Sala y cocineta', 'Sala de estar'],
    'suite presidencial' => ['Baño tipo spa', 'Cocina y sala', 'Sala y comedor']
];
$etiquetasFotos = $etiquetasFotosPorTipo[$tipo] ?? $etiquetasFotosPorTipo['individual'];
$datosTipo = [
    'individual' => ['huespedes' => '1 huésped', 'resumen' => 'Un espacio práctico y tranquilo para viajeros que buscan comodidad y privacidad.', 'amenidades' => ['Cama individual', 'Baño privado', 'Escritorio de trabajo', 'Wi-Fi'] ],
    'doble' => ['huespedes' => '2 huéspedes', 'resumen' => 'Una habitación cómoda para compartir, con espacios funcionales para descansar.', 'amenidades' => ['Cama matrimonial', 'Baño privado', 'Clóset amplio', 'Wi-Fi'] ],
    'triple' => ['huespedes' => 'Hasta 3 huéspedes', 'resumen' => 'Más espacio para viajar en familia o con amigos, con una distribución cómoda.', 'amenidades' => ['Tres plazas para dormir', 'Baño privado', 'Área de equipaje', 'Wi-Fi'] ],
    'suite' => ['huespedes' => '2 huéspedes', 'resumen' => 'Una estancia amplia que combina dormitorio y una pequeña sala para relajarse.', 'amenidades' => ['Cama king size', 'Sala de estar', 'Baño privado', 'Cocineta', 'Wi-Fi'] ],
    'suite presidencial' => ['huespedes' => 'Hasta 4 huéspedes', 'resumen' => 'La experiencia más exclusiva del hotel, con áreas separadas para descansar y convivir.', 'amenidades' => ['Dormitorio king size', 'Sala privada', 'Baño tipo spa', 'Cocina equipada', 'Área de comedor', 'Wi-Fi'] ]
];
$detalle = $datosTipo[$tipo] ?? $datosTipo['individual'];
$esPremium = $precio >= 2500;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(ucwords($habitacion['tamano'])); ?> - Grand Palace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body{font-family:'Poppins',sans-serif}.font-serif-title{font-family:'Playfair Display',serif}@media(max-width:640px){.detail-nav{flex-direction:column;align-items:stretch;gap:1rem}.detail-links{flex-wrap:wrap;justify-content:center;gap:.75rem 1rem;font-size:.72rem}}</style>
</head>
<body class="bg-slate-50 text-slate-800">
    <nav class="bg-slate-900 text-white sticky top-0 z-50 shadow-lg"><div class="detail-nav max-w-7xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">
        <a href="index.php" class="flex items-center gap-3"><i class="fas fa-hotel text-amber-400 text-3xl"></i><span class="font-serif-title text-2xl font-bold">Grand Palace</span></a>
        <div class="detail-links flex gap-6 text-sm uppercase tracking-wider font-semibold items-center"><a href="index.php" class="hover:text-amber-400">Inicio</a><a href="habitaciones.php" class="text-amber-400">Habitaciones</a><a href="galeria.php" class="hover:text-amber-400">Galería</a><a href="habitaciones.php#reservar" class="hover:text-amber-400">Reservar</a></div>
    </div></nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8 md:py-12">
        <a href="habitaciones.php" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-amber-600 mb-6"><i class="fas fa-arrow-left"></i> Volver a habitaciones</a>
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-start">
            <div>
                <div class="relative overflow-hidden rounded-2xl shadow-xl"><img data-lightbox src="<?php echo htmlspecialchars($imagenPrincipal, ENT_QUOTES, 'UTF-8'); ?>" alt="Habitación <?php echo htmlspecialchars($habitacion['tamano']); ?>. Toca para ampliar" class="w-full h-72 sm:h-[430px] object-cover cursor-zoom-in"><span class="absolute top-4 left-4 rounded-full <?php echo $esPremium ? 'bg-amber-400 text-slate-900' : 'bg-white/90 text-slate-800'; ?> px-4 py-2 text-xs font-bold uppercase tracking-wider"><?php echo $esPremium ? '<i class="fas fa-crown mr-1"></i>Experiencia premium' : 'Habitación ' . htmlspecialchars($habitacion['tamano']); ?></span><span class="absolute bottom-3 right-3 bg-slate-950/70 text-white rounded-full px-3 py-1.5 text-xs"><i class="fas fa-expand mr-1"></i>Ver imagen</span></div>
                <div class="grid grid-cols-3 gap-3 mt-3"><?php foreach ($imagenesExtra as $indice => $imagen) { ?><figure><img data-lightbox src="<?php echo htmlspecialchars($imagen, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($etiquetasFotos[$indice] ?? 'Vista de la habitación'); ?>. Toca para ampliar" class="w-full h-24 sm:h-32 object-cover rounded-xl cursor-zoom-in hover:opacity-80 transition" loading="lazy"><figcaption class="text-xs text-slate-500 text-center mt-1"><?php echo htmlspecialchars($etiquetasFotos[$indice] ?? 'Vista'); ?></figcaption></figure><?php } ?></div>
                <p class="text-xs text-slate-400 mt-2">Imágenes ilustrativas de referencia.</p>
            </div>
            <div class="bg-white rounded-2xl shadow-lg border <?php echo $esPremium ? 'border-amber-200' : 'border-slate-200'; ?> p-6 md:p-8">
                <span class="text-amber-600 text-sm uppercase tracking-wider font-semibold"><?php echo htmlspecialchars($detalle['huespedes']); ?> · Piso <?php echo (int)$habitacion['piso']; ?></span>
                <h1 class="font-serif-title text-3xl md:text-5xl font-bold text-slate-900 mt-2"><?php echo htmlspecialchars(ucwords($habitacion['tamano'])); ?></h1>
                <p class="text-slate-600 leading-7 mt-5"><?php echo htmlspecialchars($detalle['resumen']); ?></p>
                <div class="border-y border-slate-100 py-5 my-6"><span class="text-xs uppercase tracking-wider text-slate-400">Tarifa por noche</span><div class="text-3xl font-bold text-slate-900 mt-1">$<?php echo number_format($precio, 2); ?> <span class="text-sm text-slate-500 font-normal">MXN</span></div></div>
                <h2 class="font-bold text-slate-900 mb-3">Lo que encontrarás</h2>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-slate-600"><?php foreach ($detalle['amenidades'] as $amenidad) { ?><li><i class="fas fa-check text-emerald-500 mr-2"></i><?php echo htmlspecialchars($amenidad); ?></li><?php } ?></ul>
                <a href="habitaciones.php?id_habitacion=<?php echo (int)$habitacion['id']; ?>#reservar" class="mt-8 block text-center rounded-xl bg-slate-900 hover:bg-amber-500 hover:text-slate-900 text-white font-bold px-6 py-3.5 transition"><i class="fas fa-calendar-check mr-2"></i>Reservar esta habitación</a>
                <p class="text-xs text-center text-slate-400 mt-3">La disponibilidad se confirma para las fechas seleccionadas.</p>
            </div>
        </section>
    </main>
    <div id="visorImagen" class="hidden fixed inset-0 z-[100] bg-black/95 p-4 sm:p-8 items-center justify-center" role="dialog" aria-modal="true" aria-label="Imagen ampliada">
        <button id="cerrarVisor" type="button" class="absolute top-4 right-4 text-white text-3xl w-12 h-12 rounded-full bg-white/10 hover:bg-white/20" aria-label="Cerrar imagen"><i class="fas fa-times"></i></button>
        <img id="imagenAmpliada" src="" alt="" class="max-w-[95vw] max-h-[88vh] object-contain rounded-lg shadow-2xl">
        <p class="absolute bottom-3 left-0 right-0 text-center text-white/70 text-xs">Haz clic fuera de la imagen o presiona Esc para cerrar</p>
    </div>
    <footer class="bg-slate-900 text-slate-400 py-6 text-center text-sm"><a href="habitaciones.php" class="hover:text-amber-400"><i class="fas fa-arrow-left mr-1"></i>Ver todas las habitaciones</a></footer>
    <script>
        const visor = document.getElementById('visorImagen');
        const imagenAmpliada = document.getElementById('imagenAmpliada');
        const cerrarVisor = () => {
            visor.classList.add('hidden');
            visor.classList.remove('flex');
            imagenAmpliada.src = '';
            document.body.classList.remove('overflow-hidden');
        };
        document.querySelectorAll('[data-lightbox]').forEach((imagen) => {
            imagen.addEventListener('click', () => {
                const url = new URL(imagen.src);
                url.searchParams.set('w', '2200');
                url.searchParams.set('q', '90');
                imagenAmpliada.src = url.toString();
                imagenAmpliada.alt = imagen.alt;
                visor.classList.remove('hidden');
                visor.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            });
        });
        document.getElementById('cerrarVisor').addEventListener('click', cerrarVisor);
        visor.addEventListener('click', (evento) => { if (evento.target === visor) cerrarVisor(); });
        document.addEventListener('keydown', (evento) => { if (evento.key === 'Escape' && !visor.classList.contains('hidden')) cerrarVisor(); });
    </script>
</body>
</html>
