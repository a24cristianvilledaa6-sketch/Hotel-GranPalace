<?php
$contenidoSitio = [];
$archivoContenido = __DIR__ . '/contenido.json';
if (is_file($archivoContenido)) {
    $contenidoSitio = json_decode(file_get_contents($archivoContenido), true) ?: [];
}
$imagenPortada = $contenidoSitio['hero'] ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1920&q=85';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Palace Hotel & Resort</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-serif-title { font-family: 'Playfair Display', serif; }
        .home-hero { background-image: linear-gradient(90deg, rgba(15,23,42,.82), rgba(15,23,42,.25)), url('<?php echo htmlspecialchars($imagenPortada, ENT_QUOTES, 'UTF-8'); ?>'); background-size: cover; background-position: center; }
        @media (max-width: 640px) { .home-nav { flex-direction: column; align-items: stretch; gap: 1rem; } .home-links { flex-wrap: wrap; justify-content: center; gap: .75rem 1rem; font-size: .72rem; } .home-links a { white-space: nowrap; } .home-hero { min-height: 440px; } }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">
    <nav class="bg-slate-900 text-white sticky top-0 z-50 shadow-lg">
        <div class="home-nav max-w-7xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="flex items-center gap-3"><i class="fas fa-hotel text-amber-400 text-3xl"></i><span class="font-serif-title text-2xl font-bold tracking-wide">Grand Palace</span></a>
            <div class="home-links flex gap-6 text-sm uppercase tracking-wider font-semibold items-center">
                <a href="index.php" class="text-amber-400">Inicio</a>
                <a href="habitaciones.php" class="hover:text-amber-400 transition">Habitaciones</a>
                <a href="galeria.php" class="hover:text-amber-400 transition">Galería</a>
               
                <a href="admin.php" target="_blank" class="bg-amber-500 text-slate-900 px-4 py-2 rounded-lg hover:bg-amber-400 transition"><i class="fas fa-lock mr-1"></i> Admin</a>
            </div>
        </div>
    </nav>

    <main>
        <section class="home-hero min-h-[520px] md:min-h-[650px] flex items-center text-white px-5 sm:px-8">
            <div class="max-w-7xl mx-auto w-full py-16">
                <div class="max-w-2xl">
                    <span class="text-amber-300 uppercase tracking-[.25em] text-xs sm:text-sm font-semibold">Tu próxima escapada comienza aquí</span>
                    <h1 class="font-serif-title text-5xl sm:text-6xl md:text-7xl font-bold leading-tight mt-4">Un lugar para disfrutar cada momento</h1>
                    <p class="text-slate-200 text-lg md:text-xl mt-6 max-w-xl">Bienvenido a Grand Palace, un espacio pensado para descansar, compartir y descubrir una estancia llena de comodidad.</p>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-5 sm:px-6 py-16 md:py-24 grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
            <div>
                <span class="text-amber-600 uppercase tracking-wider text-sm font-semibold">Bienvenido a Grand Palace</span>
                <h2 class="font-serif-title text-3xl md:text-5xl font-bold text-slate-900 mt-3">Hospitalidad que se siente como en casa</h2>
                <p class="text-slate-600 leading-7 mt-5">Creamos un ambiente acogedor para que cada visita sea especial. Desde una pausa tranquila hasta una celebración con tus personas favoritas, nuestro equipo está listo para recibirte con atención y calidez.</p>
                <p class="text-slate-600 leading-7 mt-4">Disfruta espacios agradables, una ubicación ideal para explorar y alternativas de alojamiento para distintos estilos de viaje.</p>
                <a href="habitaciones.php" class="inline-flex items-center gap-2 mt-7 rounded-lg bg-slate-900 hover:bg-amber-500 hover:text-slate-900 text-white font-semibold px-5 py-3 transition">Conoce las habitaciones <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=900&q=85" alt="Área de alberca en un hotel" class="w-full h-56 md:h-72 object-cover rounded-2xl shadow-lg mt-8" loading="lazy">
                <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=900&q=85" alt="Fachada de hotel rodeada de vegetación" class="w-full h-56 md:h-72 object-cover rounded-2xl shadow-lg" loading="lazy">
            </div>
        </section>

        <section class="bg-white border-y border-slate-100 py-14 md:py-16">
            <div class="max-w-7xl mx-auto px-5 sm:px-6">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <span class="text-amber-600 uppercase tracking-wider text-sm font-semibold">Una estancia a tu ritmo</span>
                    <h2 class="font-serif-title text-3xl md:text-4xl font-bold text-slate-900 mt-2">Pequeños detalles, grandes momentos</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <article class="rounded-2xl bg-slate-50 p-6 text-center"><i class="fas fa-mug-hot text-amber-500 text-3xl"></i><h3 class="font-bold text-slate-900 mt-4">Descanso y comodidad</h3><p class="text-sm text-slate-500 mt-2">Espacios diseñados para recargar energía y disfrutar sin prisas.</p></article>
                    <article class="rounded-2xl bg-slate-50 p-6 text-center"><i class="fas fa-concierge-bell text-amber-500 text-3xl"></i><h3 class="font-bold text-slate-900 mt-4">Atención cálida</h3><p class="text-sm text-slate-500 mt-2">Un equipo atento para acompañarte durante tu estancia.</p></article>
                    <article class="rounded-2xl bg-slate-50 p-6 text-center"><i class="fas fa-champagne-glasses text-amber-500 text-3xl"></i><h3 class="font-bold text-slate-900 mt-4">Momentos para compartir</h3><p class="text-sm text-slate-500 mt-2">Un ambiente especial para viajes, reuniones y celebraciones.</p></article>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-5 sm:px-6 py-14 flex flex-col md:flex-row gap-6 items-center justify-between">
            <div><h2 class="font-serif-title text-2xl md:text-3xl font-bold text-slate-900">Encuentra el espacio ideal para tu viaje</h2><p class="text-slate-500 mt-2">Explora las opciones y consulta disponibilidad para tus fechas.</p></div>
            <a href="habitaciones.php" class="shrink-0 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-900 font-bold px-6 py-3 transition">Ver habitaciones <i class="fas fa-arrow-right ml-2"></i></a>
        </section>
    </main>

    <footer class="bg-slate-900 text-slate-400 py-7 text-center text-sm border-t border-slate-800"><p>&copy; <?php echo date('Y'); ?> Grand Palace Hotel. Todos los derechos reservados.</p></footer>
</body>
</html>
