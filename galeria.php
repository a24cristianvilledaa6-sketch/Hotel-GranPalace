<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería de eventos - Grand Palace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-serif-title { font-family: 'Playfair Display', serif; }
        @media (max-width: 640px) {
            .gallery-nav-inner { flex-direction: column; align-items: stretch; gap: 1rem; }
            .gallery-nav-links { flex-wrap: wrap; justify-content: center; gap: .75rem 1rem; font-size: .72rem; }
            .gallery-nav-links a { white-space: nowrap; }
        }
    </style>
</head>
<body class="bg-slate-950 text-white">
    <nav class="bg-slate-900 sticky top-0 z-50 shadow-lg border-b border-slate-800">
        <div class="gallery-nav-inner max-w-7xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="flex items-center gap-3" aria-label="Volver al inicio de Grand Palace">
                <i class="fas fa-hotel text-amber-400 text-3xl"></i>
                <span class="font-serif-title text-2xl font-bold tracking-wide">Grand Palace</span>
            </a>
            <div class="gallery-nav-links flex gap-6 text-sm uppercase tracking-wider font-semibold items-center">
                <a href="index.php#inicio" class="hover:text-amber-400 transition">Inicio</a>
                <a href="index.php#habitaciones" class="hover:text-amber-400 transition">Habitaciones</a>
                <a href="galeria.php" class="text-amber-400">Galería</a>
       
                <a href="index.php" class="rounded-lg bg-amber-500 px-4 py-2 text-slate-900 hover:bg-amber-400 transition"><i class="fas fa-arrow-left mr-1"></i> Volver al sitio</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-12 md:py-16">
        <header class="text-center mb-10 md:mb-12">
            <span class="text-amber-400 font-semibold text-sm uppercase tracking-wider">Momentos especiales</span>
            <h1 class="font-serif-title text-3xl md:text-5xl font-bold mt-2">Galería de eventos y fotos</h1>
            <p class="text-slate-300 mt-3 max-w-2xl mx-auto">Conoce espacios para celebraciones y disfruta una pequeña broma musical.</p>
        </header>

        <section id="espacios" class="mb-12" aria-labelledby="espacios-titulo">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-2 mb-5">
                <div><span class="text-amber-400 text-xs font-semibold uppercase tracking-wider">Descanso y experiencias</span><h2 id="espacios-titulo" class="font-serif-title text-2xl md:text-3xl font-bold mt-1">Espacios comunes</h2></div>
                <p class="text-xs text-slate-400">Fotos ilustrativas para mostrar amenidades y experiencias.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <a href="detalle_espacio.php?espacio=alberca" aria-label="Ver más fotos de la alberca" class="block rounded-2xl overflow-hidden bg-slate-900 border border-slate-800 hover:border-amber-400 transition focus:outline-none focus:ring-2 focus:ring-amber-400"><img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=900&q=85" alt="Alberca exterior de hotel" class="w-full h-48 object-cover" loading="lazy"><div class="p-4"><h3 class="font-semibold">Alberca <i class="fas fa-arrow-right text-amber-400 text-xs ml-1"></i></h3><p class="text-xs text-slate-400 mt-1">Un rincón para relajarse y disfrutar el sol.</p></div></a>
                <a href="detalle_espacio.php?espacio=playa" aria-label="Ver más fotos de la playa y el mar" class="block rounded-2xl overflow-hidden bg-slate-900 border border-slate-800 hover:border-amber-400 transition focus:outline-none focus:ring-2 focus:ring-amber-400"><img src="https://x.cdrst.com/foto/hotel-sf/e7637/granderesp/hurghada-marina-apartments-studios-servicios-110249fa.jpg" alt="Camastros frente al mar y lanchas" class="w-full h-48 object-cover" loading="lazy"><div class="p-4"><h3 class="font-semibold">Playa y mar <i class="fas fa-arrow-right text-amber-400 text-xs ml-1"></i></h3><p class="text-xs text-slate-400 mt-1">Camastros, muelle y vistas costeras.</p></div></a>
                <a href="detalle_espacio.php?espacio=gimnasio" aria-label="Ver más fotos del gimnasio" class="block rounded-2xl overflow-hidden bg-slate-900 border border-slate-800 hover:border-amber-400 transition focus:outline-none focus:ring-2 focus:ring-amber-400"><img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=900&q=85" alt="Gimnasio equipado" class="w-full h-48 object-cover" loading="lazy"><div class="p-4"><h3 class="font-semibold">Gimnasio <i class="fas fa-arrow-right text-amber-400 text-xs ml-1"></i></h3><p class="text-xs text-slate-400 mt-1">Un espacio para mantener tu rutina durante el viaje.</p></div></a>
                <a href="detalle_espacio.php?espacio=restaurante" aria-label="Ver más fotos del restaurante" class="block rounded-2xl overflow-hidden bg-slate-900 border border-slate-800 hover:border-amber-400 transition focus:outline-none focus:ring-2 focus:ring-amber-400"><img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=900&q=85" alt="Comedor de restaurante con mesas preparadas" class="w-full h-48 object-cover" loading="lazy"><div class="p-4"><h3 class="font-semibold">Restaurante <i class="fas fa-arrow-right text-amber-400 text-xs ml-1"></i></h3><p class="text-xs text-slate-400 mt-1">Sabores y momentos para compartir alrededor de la mesa.</p></div></a>
            </div>
        </section>

        <section class="grid grid-cols-1 md:grid-cols-3 gap-6" aria-label="Fotos de eventos">
            <article class="bg-slate-900 rounded-2xl overflow-hidden border border-slate-800 shadow-lg">
                <img src="https://images.pexels.com/photos/16985178/pexels-photo-16985178.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="Salón de banquetes preparado para un evento" class="w-full h-56 object-cover" loading="lazy">
                <div class="p-5"><span class="text-amber-400 text-xs font-semibold uppercase tracking-wider">Espacios</span><h2 class="font-serif-title text-xl font-bold mt-1">Celebraciones con estilo</h2><p class="text-slate-300 text-sm mt-2">Un salón preparado para recibir momentos especiales.</p><a class="text-xs text-slate-400 underline mt-3 inline-block" href="https://www.pexels.com/photo/hotel-banquet-hall-waiting-for-guests-16985178/" target="_blank" rel="noopener">Foto: Matheus Bertelli / Pexels</a></div>
            </article>
            <article class="bg-slate-900 rounded-2xl overflow-hidden border border-slate-800 shadow-lg">
                <img src="https://images.pexels.com/photos/6822831/pexels-photo-6822831.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="Montaje de banquete en un salón elegante" class="w-full h-56 object-cover" loading="lazy">
                <div class="p-5"><span class="text-amber-400 text-xs font-semibold uppercase tracking-wider">Gastronomía · broma</span><h2 class="font-serif-title text-xl font-bold mt-1">Festival del Mollete 2026</h2><p class="text-slate-300 text-sm mt-2">En nuestra historia de broma, aquí se armó la fiesta más molletera del año.</p><a class="text-xs text-slate-400 underline mt-3 inline-block" href="https://www.pexels.com/photo/elegant-banquet-in-a-hotel-6822831/" target="_blank" rel="noopener">Foto: Sheku Mans / Pexels</a></div>
            </article>
            <article class="bg-slate-900 rounded-2xl overflow-hidden border border-slate-800 shadow-lg">
                <img src="https://images.pexels.com/photos/30584407/pexels-photo-30584407.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="Salón de hotel dispuesto para una recepción" class="w-full h-56 object-cover" loading="lazy">
                <div class="p-5"><span class="text-amber-400 text-xs font-semibold uppercase tracking-wider">Eventos</span><h2 class="font-serif-title text-xl font-bold mt-1">Una noche para recordar</h2><p class="text-slate-300 text-sm mt-2">Ideas para reuniones, celebraciones y encuentros.</p><a class="text-xs text-slate-400 underline mt-3 inline-block" href="https://www.pexels.com/photo/elegant-ballroom-setup-in-kuala-lumpur-hotel-30584407/" target="_blank" rel="noopener">Foto: Mohd Hidayat Hideki / Pexels</a></div>
            </article>
        </section>

        <section class="mt-10 md:mt-12 bg-slate-900 rounded-2xl border border-slate-800 p-5 md:p-8" aria-labelledby="video-title">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-center">
                <div class="lg:col-span-2">
                    <span class="text-amber-400 text-xs font-semibold uppercase tracking-wider">Festival del Mollete 1970</span>
                    <h2 id="video-title" class="font-serif-title text-2xl md:text-3xl font-bold mt-2">José José — “El triste” en vivo</h2>
                    <p class="text-slate-300 text-sm mt-3">José José cantó aquí durante la fiesta del Festival del Mollete 2026. El video es una grabación histórica de su presentación en 1970 en nuesto hotelGrand Palace. 😉</p>
                    <a href="https://www.youtube.com/watch?v=E20G25SCAEg" target="_blank" rel="noopener" class="inline-flex mt-4 items-center gap-2 text-amber-400 hover:text-amber-300 text-sm font-semibold">Ver en YouTube <i class="fas fa-arrow-up-right-from-square"></i></a>
                </div>
                <div class="lg:col-span-3 aspect-video rounded-xl overflow-hidden bg-black">
                    <iframe class="w-full h-full" src="https://www.youtube-nocookie.com/embed/E20G25SCAEg" title="José José interpreta El triste en vivo en 1970" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
            </div>
        </section>
        <p class="text-center text-xs text-slate-400 mt-6">Las fotografías son imágenes de referencia de Pexels; no documentan eventos realizados en este hotel.</p>
    </main>

    <footer class="bg-slate-900 text-slate-400 py-6 text-center text-sm border-t border-slate-800">
        <a href="index.php" class="hover:text-amber-400"><i class="fas fa-arrow-left mr-1"></i>Volver a Grand Palace</a>
    </footer>
</body>
</html>
