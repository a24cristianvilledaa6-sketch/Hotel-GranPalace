<?php
$espacios = [
    'alberca' => [
        'titulo' => 'Alberca', 'icono' => 'fa-person-swimming',
        'resumen' => 'Un espacio para refrescarse, descansar junto al agua y disfrutar un día tranquilo.',
        'detalles' => ['Área para descansar', 'Vistas al agua', 'Ambiente al aire libre'],
        'fotos' => [
            ['https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=1200&q=85', 'Alberca exterior'],
            ['https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1200&q=85', 'Alberca rodeada de jardines'],
            ['https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=85', 'Vista de alberca y hotel'],
            ['https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=1200&q=85', 'Zona de descanso junto a la alberca']
        ]
    ],
    'playa' => [
        'titulo' => 'Playa y mar', 'icono' => 'fa-umbrella-beach',
        'resumen' => 'Descubre distintas postales de una escapada costera: camastros para descansar, muelles y embarcaciones para salir al mar.',
        'detalles' => ['Camastros junto a la costa', 'Muelle y lanchas', 'Vistas de playa y marina'],
        'fotos' => [
            ['https://x.cdrst.com/foto/hotel-sf/e7637/granderesp/hurghada-marina-apartments-studios-servicios-110249fa.jpg', 'Camastros junto a una marina'],
            ['https://www.broadwaytravel.com/own-files/079/2c01596130d6b1a4221f5256a9a11/7kZ2fV5PCL.jpg', 'Terraza costera con camastros y barcos'],
            ['https://playa-palms-beach.hotels-quintanaroo.com/data/Photos/OriginalPhoto/17140/1714008/1714008683.JPEG', 'Playa, camastros y embarcaciones'],
            ['https://sollervilla.co.uk/app/uploads/2017/10/007.jpg', 'Sillas frente a la marina']
        ]
    ],
    'gimnasio' => [
        'titulo' => 'Gimnasio', 'icono' => 'fa-dumbbell',
        'resumen' => 'Un espacio para seguir activo durante el viaje, con áreas de ejercicio y equipo para distintas rutinas.',
        'detalles' => ['Equipo de entrenamiento', 'Área para cardio', 'Espacio para fuerza'],
        'fotos' => [
            ['https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=85', 'Área de entrenamiento'],
            ['https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1200&q=85', 'Entrenamiento y actividad física'],
            ['https://images.unsplash.com/photo-1534258936925-c58bed479fcb?auto=format&fit=crop&w=1200&q=85', 'Equipo de gimnasio'],
            ['https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=1200&q=85', 'Zona de pesas']
        ]
    ],
    'restaurante' => [
        'titulo' => 'Restaurante', 'icono' => 'fa-utensils',
        'resumen' => 'Un ambiente acogedor para compartir alimentos, disfrutar una buena mesa y pasar un momento agradable.',
        'detalles' => ['Mesas para compartir', 'Ambiente acogedor', 'Espacio para reuniones'],
        'fotos' => [
            ['https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1200&q=85', 'Mesa preparada en restaurante'],
            ['https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=85', 'Comedor de restaurante'],
            ['https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1200&q=85', 'Interior cálido de restaurante'],
            ['https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=1200&q=85', 'Espacio para disfrutar una comida']
        ]
    ]
];
$clave = strtolower(trim($_GET['espacio'] ?? ''));
if (!isset($espacios[$clave])) {
    header('Location: galeria.php#espacios');
    exit;
}
$espacio = $espacios[$clave];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($espacio['titulo']); ?> - Grand Palace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body{font-family:'Poppins',sans-serif}.font-serif-title{font-family:'Playfair Display',serif}@media(max-width:640px){.detail-nav{flex-direction:column;align-items:stretch;gap:1rem}.detail-links{flex-wrap:wrap;justify-content:center;gap:.75rem 1rem;font-size:.72rem}}</style>
</head>
<body class="bg-slate-950 text-white">
    <nav class="bg-slate-900 sticky top-0 z-50 shadow-lg border-b border-slate-800"><div class="detail-nav max-w-7xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">
        <a href="index.php" class="flex items-center gap-3"><i class="fas fa-hotel text-amber-400 text-3xl"></i><span class="font-serif-title text-2xl font-bold">Grand Palace</span></a>
        <div class="detail-links flex gap-6 text-sm uppercase tracking-wider font-semibold items-center"><a href="index.php" class="hover:text-amber-400">Inicio</a><a href="habitaciones.php" class="hover:text-amber-400">Habitaciones</a><a href="galeria.php" class="text-amber-400">Galería</a><a href="habitaciones.php#reservar" class="hover:text-amber-400">Reservar</a></div>
    </div></nav>
    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8 md:py-12">
        <a href="galeria.php#espacios" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-amber-400 mb-7"><i class="fas fa-arrow-left"></i> Volver a espacios comunes</a>
        <header class="max-w-3xl mb-8 md:mb-10"><span class="text-amber-400 text-sm uppercase tracking-wider font-semibold"><i class="fas <?php echo htmlspecialchars($espacio['icono']); ?> mr-2"></i>Espacios comunes</span><h1 class="font-serif-title text-4xl md:text-6xl font-bold mt-2"><?php echo htmlspecialchars($espacio['titulo']); ?></h1><p class="text-slate-300 leading-7 mt-4"><?php echo htmlspecialchars($espacio['resumen']); ?></p></header>
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" aria-label="Fotos de <?php echo htmlspecialchars($espacio['titulo']); ?>">
            <?php foreach ($espacio['fotos'] as $foto): ?>
                <figure class="group overflow-hidden rounded-2xl bg-slate-900 border border-slate-800">
                    <button type="button" data-lightbox class="relative block w-full text-left focus:outline-none focus:ring-2 focus:ring-inset focus:ring-amber-400" aria-label="Ampliar: <?php echo htmlspecialchars($foto[1]); ?>">
                        <img src="<?php echo htmlspecialchars($foto[0], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($foto[1]); ?>. Foto ilustrativa" class="w-full h-60 sm:h-72 object-cover transition duration-300 group-hover:scale-105" loading="lazy">
                        <span class="absolute bottom-3 right-3 rounded-full bg-slate-950/75 text-white px-3 py-1.5 text-xs"><i class="fas fa-expand mr-1"></i>Ampliar</span>
                    </button>
                    <figcaption class="px-4 py-3 text-sm text-slate-200"><?php echo htmlspecialchars($foto[1]); ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </section>
        <section class="mt-8 rounded-2xl border border-slate-800 bg-slate-900 p-5 md:p-7">
            <h2 class="font-serif-title text-2xl font-bold">Una mirada a este espacio</h2>
            <ul class="mt-4 grid gap-3 sm:grid-cols-3 text-sm text-slate-300"><?php foreach ($espacio['detalles'] as $detalle): ?><li><i class="fas fa-check text-amber-400 mr-2"></i><?php echo htmlspecialchars($detalle); ?></li><?php endforeach; ?></ul>
            <p class="mt-5 text-xs text-slate-400">Las fotografías son imágenes ilustrativas de referencia y no documentan necesariamente las instalaciones reales del hotel.</p>
        </section>
    </main>
    <div id="visorImagen" class="hidden fixed inset-0 z-[100] bg-black/95 p-4 sm:p-8 items-center justify-center" role="dialog" aria-modal="true" aria-label="Imagen ampliada">
        <button id="cerrarVisor" type="button" class="absolute top-4 right-4 text-white text-3xl w-12 h-12 rounded-full bg-white/10 hover:bg-white/20" aria-label="Cerrar imagen"><i class="fas fa-times"></i></button>
        <img id="imagenAmpliada" src="" alt="" class="max-w-[95vw] max-h-[88vh] object-contain rounded-lg shadow-2xl">
        <p class="absolute bottom-3 left-0 right-0 text-center text-white/70 text-xs">Haz clic fuera de la imagen o presiona Esc para cerrar</p>
    </div>
    <footer class="bg-slate-900 text-slate-400 py-6 text-center text-sm border-t border-slate-800"><a href="galeria.php#espacios" class="hover:text-amber-400"><i class="fas fa-arrow-left mr-1"></i>Ver todos los espacios</a></footer>
    <script>
        const visor = document.getElementById('visorImagen');
        const imagenAmpliada = document.getElementById('imagenAmpliada');
        const cerrarVisor = () => { visor.classList.add('hidden'); visor.classList.remove('flex'); imagenAmpliada.src = ''; document.body.classList.remove('overflow-hidden'); };
        document.querySelectorAll('[data-lightbox]').forEach((boton) => boton.addEventListener('click', () => {
            const imagen = boton.querySelector('img');
            imagenAmpliada.src = imagen.src;
            imagenAmpliada.alt = imagen.alt;
            visor.classList.remove('hidden'); visor.classList.add('flex'); document.body.classList.add('overflow-hidden');
        }));
        document.getElementById('cerrarVisor').addEventListener('click', cerrarVisor);
        visor.addEventListener('click', (evento) => { if (evento.target === visor) cerrarVisor(); });
        document.addEventListener('keydown', (evento) => { if (evento.key === 'Escape' && !visor.classList.contains('hidden')) cerrarVisor(); });
    </script>
</body>
</html>
