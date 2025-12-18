<?php
// pages/clinica.php

// 1. Incluir DB (aunque no se use, el header puede necesitarlo)
require_once __DIR__ . '/../config/db.php';

// 2. Definir el título de la página
$page_title = 'Clínica Veterinaria - Puppy Confort';

// 3. Incluir el header
require_once __DIR__ . '/../includes/header.php';


?>

<!-- Hero de la Clínica -->
<section class="relative bg-brand-pale py-24 sm:py-32">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold text-gray-900">Nuestra Clínica Veterinaria</h1>
        <p class="mt-4 text-xl text-gray-600 max-w-2xl mx-auto">
            El cuidado y la salud de tu mascota son nuestra prioridad.
        </p>
    </div>
</section>

<!-- Contenido de la Clínica -->
<section class="py-16 sm:py-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            
            <!-- Imagen -->
            <div>
                <img src="<?php echo BASE_URL('/img/clinica_4.jpg'); ?>"  
                     alt="Veterinario cuidando mascota"
                     class="rounded-xl shadow-lg w-full">
            </div>

            <!-- Texto de Servicios -->
            <div class="prose prose-lg max-w-none">
                <h2 class="text-3xl font-bold text-gray-900">Servicios Destacados</h2>
                <p>
                    Contamos con un equipo de profesionales apasionados por los animales, listos para ofrecer
                    la mejor atención médica y preventiva.
                </p>
                <ul>
                    <li>Consultas generales y especializadas.</li>
                    <li>Vacunación y desparasitación.</li>
                    <li>Cirugías y hospitalización.</li>
                    <li>Laboratorio y diagnósticos por imagen.</li>
                    <li>Medicina preventiva y planes de salud.</li>
                </ul>
                <p>
                    Nuestras instalaciones están equipadas con la última tecnología para garantizar
                    un diagnóstico preciso y un tratamiento efectivo.
                </p>
                <a href="pages/contacto.php" class="inline-block bg-brand-green text-white px-6 py-3 rounded-full font-semibold text-base hover:bg-opacity-90 transition-all no-underline">
                    Agenda tu Cita
                </a>
            </div>

        </div>
    </div>
</section>

<?php
// 4. Incluir el footer
require_once __DIR__ . '/../includes/footer.php';
?>
	
