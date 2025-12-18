<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Puppy Confort - Bienestar para tu Mascota</title>
    <!-- Incluimos Tailwind CSS para el diseño rápido -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Iconos (para el carrito y perfil) -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Fuente Inter (similar a la referencia) */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Color verde personalizado */
        .bg-brand-green { background-color: #00D969; }
        .text-brand-green { color: #00D969; }
        .border-brand-green { border-color: #00D969; }
        .bg-brand-pale { background-color: #f0fdf4; } /* Verde pálido para el footer */
        .bg-brand-cream { background-color: #faf8f5; } /* Crema para productos */
    </style>
</head>
<body class="bg-white text-gray-800">

    <!-- 
      HEADER / NAV
      Aquí conectamos los enlaces del menú y los botones de cuenta 
      a tu estructura de archivos PHP.
    -->
    <header class="sticky top-0 bg-white shadow-sm z-50">
        <nav class="container mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <!-- LOGO: Apunta a index.php -->
            <a href="index.php" class="text-2xl font-bold text-gray-900">
                Puppy Confort
            </a>

            <!-- NAVEGACIÓN PRINCIPAL: Apunta a /pages/ -->
            <div class="hidden md:flex items-center space-x-6">
                <a href="pages/clinica.php" class="text-gray-600 hover:text-brand-green transition-colors">Veterinaria</a>
                <a href="pages/tienda.php" class="text-gray-600 hover:text-brand-green transition-colors">Tienda</a>
                <a href="pages/peluqueria.php" class="text-gray-600 hover:text-brand-green transition-colors">Peluquería</a>
            </div>

            <!-- BOTONES DE ACCIÓN: Apuntan a /account/ y /pages/ -->
            <div class="flex items-center space-x-4">
                <!-- Icono de Carrito -->
                <a href="pages/carrito.php" class="text-gray-600 hover:text-brand-green" title="Ver carrito">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                </a>
                <!-- Botón Login -->
                <a href="account/login.php" class="hidden sm:inline-block text-sm text-gray-600 hover:text-brand-green transition-colors">
                    Iniciar Sesión
                </a>
                <!-- Botón Registro -->
                <a href="account/register.php" class="text-sm bg-brand-green text-white px-4 py-2 rounded-full font-medium hover:bg-opacity-90 transition-colors">
                    Registrarse
                </a>
            </div>
        </nav>
    </header>

    <main>
        <!-- 
          HERO SECTION
          El botón "Explorar" usualmente lleva a la tienda.
        -->
        <section class="relative py-20 sm:py-32 bg-gray-50 overflow-hidden rounded-lg m-4 md:m-8">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight">
                    Todo para el bienestar <br> de tu mascota
                </h1>
                <p class="mt-4 text-lg text-gray-600 max-w-xl mx-auto">
                    Encuentra todo lo que necesitas para tu mejor amigo en un solo lugar.
                </p>
                <!-- BOTÓN CTA: Apunta a la tienda -->
                <a href="pages/tienda.php" class="mt-8 inline-block bg-brand-green text-white px-8 py-3 rounded-full font-semibold text-lg hover:bg-opacity-90 transition-all shadow-lg">
                    Explorar Servicios
                </a>
            </div>
            <!-- Imagen de fondo (simulada) -->
            <img src="https://placehold.co/1600x600/a3e635/f0fdf4?text=Perro+Feliz" 
                 alt="Perro feliz en un parque"
                 class="absolute inset-0 w-full h-full object-cover opacity-20 z-0">
        </section>

        <!-- 
          SECCIÓN DE SERVICIOS
          Cada tarjeta apunta a su página específica en /pages/
        -->
        <section class="py-16 sm:py-24">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Nuestros Servicios</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <!-- Tarjeta: Clínica Veterinaria -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all hover:shadow-2xl">
                        <img src="https://placehold.co/600x400/c7d2fe/4338ca?text=Veterinaria" alt="Clínica Veterinaria" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2">Clínica Veterinaria</h3>
                            <p class="text-gray-600 mb-4">Cuidado experto para la salud de tu mascota.</p>
                            <!-- Enlace a clinica.php -->
                            <a href="pages/clinica.php" class="font-medium text-brand-green hover:underline">
                                Ver más &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Tarjeta: Tienda Online -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all hover:shadow-2xl">
                        <img src="https://placehold.co/600x400/a5f3fc/0e7490?text=Tienda" alt="Tienda Online" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2">Tienda Online</h3>
                            <p class="text-gray-600 mb-4">Todos los productos, alimento y accesorios.</p>
                            <!-- Enlace a tienda.php -->
                            <a href="pages/tienda.php" class="font-medium text-brand-green hover:underline">
                                Ver más &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Tarjeta: Peluquería Canina -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all hover:shadow-2xl">
                        <img src="https://placehold.co/600x400/fecdd3/be123c?text=Peluqueria" alt="Peluquería Canina" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2">Peluquería Canina</h3>
                            <p class="text-gray-600 mb-4">Engríe a tu mascota con un baño y corte.</p>
                            <!-- Enlace a peluqueria.php -->
                            <a href="pages/peluqueria.php" class="font-medium text-brand-green hover:underline">
                                Ver más &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 
          PRODUCTOS DESTACADOS
          Los botones "Añadir al carrito" son formularios.
        -->
        <section class="py-16 sm:py-24 bg-gray-50">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Productos Destacados</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    
                    <!-- Producto 1 -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden text-center p-6">
                        <div class="bg-brand-cream rounded-lg p-4 mb-4">
                            <img src="https://placehold.co/300x300/f5f5f4/3f3f46?text=Producto+1" alt="Producto 1" class="w-full h-40 object-contain">
                        </div>
                        <h3 class="text-lg font-semibold">Alimento Balanceado</h3>
                        <p class="text-gray-900 font-bold text-xl my-2">$25.00</p>
                        <!-- 
                          Añadir al Carrito
                          Esto debería ser un formulario que envía el ID del producto
                          a tu script de carrito.php (o un script de 'add_to_cart.php').
                          Por simplicidad, lo enlazamos a carrito.php.
                        -->
                        <form action="pages/carrito.php" method="POST" class="mt-4">
                            <input type="hidden" name="product_id" value="101">
                            <button type="submit" class="w-full bg-gray-100 text-gray-800 font-medium py-2 px-4 rounded-full hover:bg-gray-200 transition-colors">
                                Añadir al Carrito
                            </button>
                        </form>
                    </div>

                    <!-- Producto 2 (similar) -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden text-center p-6">
                        <div class="bg-brand-cream rounded-lg p-4 mb-4">
                            <img src="https://placehold.co/300x300/f5f5f4/3f3f46?text=Producto+2" alt="Producto 2" class="w-full h-40 object-contain">
                        </div>
                        <h3 class="text-lg font-semibold">Juguete Interactivo</h3>
                        <p class="text-gray-900 font-bold text-xl my-2">$15.00</p>
                        <form action="pages/carrito.php" method="POST" class="mt-4">
                            <input type="hidden" name="product_id" value="102">
                            <button type="submit" class="w-full bg-gray-100 text-gray-800 font-medium py-2 px-4 rounded-full hover:bg-gray-200 transition-colors">
                                Añadir al Carrito
                            </button>
                        </form>
                    </div>
                    
                    <!-- Producto 3 (similar) -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden text-center p-6">
                        <div class="bg-brand-cream rounded-lg p-4 mb-4">
                            <img src="https://placehold.co/300x300/f5f5f4/3f3f46?text=Producto+3" alt="Producto 3" class="w-full h-40 object-contain">
                        </div>
                        <h3 class="text-lg font-semibold">Cama Acolchada</h3>
                        <p class="text-gray-900 font-bold text-xl my-2">$45.00</p>
                        <form action="pages/carrito.php" method="POST" class="mt-4">
                            <input type="hidden" name="product_id" value="103">
                            <button type="submit" class="w-full bg-gray-100 text-gray-800 font-medium py-2 px-4 rounded-full hover:bg-gray-200 transition-colors">
                                Añadir al Carrito
                            </button>
                        </form>
                    </div>

                    <!-- Producto 4 (similar) -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden text-center p-6">
                        <div class="bg-brand-cream rounded-lg p-4 mb-4">
                            <img src="https://placehold.co/300x300/f5f5f4/3f3f46?text=Producto+4" alt="Producto 4" class="w-full h-40 object-contain">
                        </div>
                        <h3 class="text-lg font-semibold">Kit de Aseo</h3>
                        <p class="text-gray-900 font-bold text-xl my-2">$22.00</p>
                        <form action="pages/carrito.php" method="POST" class="mt-4">
                            <input type="hidden" name="product_id" value="104">
                            <button type="submit" class="w-full bg-gray-100 text-gray-800 font-medium py-2 px-4 rounded-full hover:bg-gray-200 transition-colors">
                                Añadir al Carrito
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <!-- 
      FOOTER
      Aquí también podrías enlazar a pages/contacto.php o pages/sucursales.php
    -->
    <footer class="bg-brand-pale text-gray-700 py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <!-- Columna 1: Logo y Copyright -->
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Puppy Confort</h3>
                    <p class="text-sm">&copy; 2025 Puppy Confort. <br> Todos los derechos reservados.</p>
                </div>
                
                <!-- Columna 2: Mapa del Sitio (usando tus archivos) -->
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Navegación</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="pages/clinica.php" class="hover:underline">Veterinaria</a></li>
                        <li><a href="pages/tienda.php" class="hover:underline">Tienda</a></li>
                        <li><a href="pages/peluqueria.php" class="hover:underline">Peluquería</a></li>
                    </ul>
                </div>

                <!-- Columna 3: Ayuda (usando tus archivos) -->
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Ayuda</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="pages/faq.php" class="hover:underline">Preguntas Frecuentes</a></li>
                        <li><a href="pages/contacto.php" class="hover:underline">Contacto</a></li>
                        <li><a href="pages/sucursales.php" class="hover:underline">Sucursales</a></li>
                    </ul>
                </div>

                <!-- Columna 4: Contacto (Info estática) -->
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Contáctanos</h4>
                    <ul class="space-y-2 text-sm">
                        <li>Email: info@puppyconfort.com</li>
                        <li>Tel: +123 456 7890</li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- Script para inicializar los iconos -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>