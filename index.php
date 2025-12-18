<?php
// index.php (Reemplaza a index.html)

// 1. Incluir DB (el header puede necesitarlo)

// 2. Definir el título de la página
$page_title = 'Puppy Confort - Bienestar para tu Mascota';

// 3. Incluir el header (esto mostrará el Nav )
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';


?>

<!-- 
  Este es el contenido HTML estático que tenías en index.html,
  ahora 'envuelto' por el header y footer dinámicos de PHP.
-->
<main>
    <!-- HERO SECTION -->
    <section class="relative py-20 sm:py-32 bg-gray-50 overflow-hidden rounded-lg m-4 md:m-8">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight">
                Todo para el bienestar <br> de tu mascota
            </h1>
            <p class="mt-4 text-lg text-gray-600 max-w-xl mx-auto">
                Encuentra todo lo que necesitas para tu mejor amigo en un solo lugar.
            </p>
            <!-- BOTÓN CTA: Apunta a la tienda -->
            <a href="<?php echo BASE_URL; ?>/pages/tienda.php" class="mt-8 inline-block bg-brand-green text-white px-8 py-3 rounded-full font-semibold text-lg hover:bg-opacity-90 transition-all shadow-lg">
                Explorar Servicios
            </a>
        </div>
        <!-- Imagen de fondo (simulada) -->
        <img src="<?php echo BASE_URL('/img/banner.jpg'); ?>" 
             alt="Perro feliz en un parque"
             class="absolute inset-0 w-full h-full object-cover opacity-40 z-0">
    </section>

    <!-- SECCIÓN DE SERVICIOS -->
    <section class="py-16 sm:py-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Nuestros Servicios</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Tarjeta: Clínica Veterinaria -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all hover:shadow-2xl">
                    <img src="<?php echo BASE_URL('/img/clinica_3.jpg'); ?>"  alt="Clínica Veterinaria" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">Clínica Veterinaria</h3>
                        <p class="text-gray-600 mb-4">Cuidado experto para la salud de tu mascota.</p>
                        <a href="<?php echo BASE_URL; ?>/pages/clinica.php" class="font-medium text-brand-green hover:underline">
                            Ver más &rarr;
                        </a>
                    </div>
                </div>

                <!-- Tarjeta: Tienda Online -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all hover:shadow-2xl">
                    <img src="<?php echo BASE_URL('/img/tienda.jpg'); ?>"  alt="Tienda Online" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">Tienda Online</h3>
                        <p class="text-gray-600 mb-4">Todos los productos, alimento y accesorios.</p>
                        <a href="<?php echo BASE_URL; ?>/pages/tienda.php" class="font-medium text-brand-green hover:underline">
                            Ver más &rarr;
                        </a>
                    </div>
                </div>

                <!-- Tarjeta: Peluquería Canina -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all hover:shadow-2xl">
                    <img src="<?php echo BASE_URL('/img/peluqueria.jpg'); ?>"  alt="Peluquería Canina" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">Peluquería Canina</h3>
                        <p class="text-gray-600 mb-4">Engríe a tu mascota con un baño y corte.</p>
                        <a href="<?php echo BASE_URL; ?>/pages/peluqueria.php" class="font-medium text-brand-green hover:underline">
                            Ver más &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUCTOS DESTACADOS (Placeholder) -->
    <!-- (Tu index.php podría también hacer una consulta a la DB 
         para mostrar productos reales aquí, similar a tienda.php) -->
    <section class="py-16 sm:py-24 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Productos Destacados</h2>
            <div class="text-center text-gray-600">
                <p>Nuestros productos más populares aparecerán aquí.</p>
                <a href="<?php echo BASE_URL; ?>/pages/tienda.php" class="mt-4 inline-block font-medium text-brand-green hover:underline">
                    Ver todos los productos &rarr;
                </a>
            </div>
        </div>
    </section>
</main>

<?php
// 4. Incluir el footer
require_once __DIR__ . '/includes/footer.php';
?>