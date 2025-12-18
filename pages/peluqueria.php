<?php
// pages/peluqueria.php

// 1. Incluir DB (aunque no se use, el header puede necesitarlo)
require_once __DIR__ . '/../config/db.php';

// 2. Definir el título de la página
$page_title = 'Peluquería Canina - Puppy Confort';

// 3. Incluir el header

require_once __DIR__ . '/../includes/header.php';

?>

<!-- Hero de la Peluquería -->
<section class="relative bg-brand-pale py-24 sm:py-32">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold text-gray-900">Peluquería Canina</h1>
        <p class="mt-4 text-xl text-gray-600 max-w-2xl mx-auto">
            El servicio de grooming que tu mascota merece.
        </p>
    </div>
</section>

<!-- Contenido de la Peluquería -->
<section class="py-16 sm:py-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            
            <!-- Texto de Servicios -->
            <div class="prose prose-lg max-w-none">
                <h2 class="text-3xl font-bold text-gray-900">Un Spa para tu Mejor Amigo</h2>
                <p>
                    Nuestro servicio de peluquería utiliza productos hipoalergénicos de la más alta calidad, 
                    asegurando que el pelaje de tu mascota quede limpio, suave y brillante.
                </p>
                <p>Nuestros paquetes de grooming incluyen:</p>
                <ul>
                    <li>Baño y secado profesional.</li>
                    <li>Corte de pelo y peinado según la raza.</li>
                    <li>Limpieza de oídos y corte de uñas.</li>
                    <li>Tratamientos de hidratación de pelaje.</li>
                    <li>Servicio anti-pulgas (opcional).</li>
                </ul>
                <p>
                    Contamos con estilistas pacientes y amantes de los animales, 
                    capacitados para manejar mascotas de todos los tamaños y temperamentos.
                </p>
                <a href="pages/contacto.php" class="inline-block bg-brand-green text-white px-6 py-3 rounded-full font-semibold text-base hover:bg-opacity-90 transition-all no-underline">
                    Reservar Turno
                </a>
            </div>

            <!-- Imagen -->
            <div>
                <img src= "<?php echo BASE_URL('/img/peluqueria.jpg'); ?>"
                     alt="Perro en peluquería"
                     class="rounded-xl shadow-lg w-full">
            </div>

        </div>
    </div>
</section>

<?php
// 4. Incluir el footer
require_once __DIR__ . '/../includes/footer.php';
?>