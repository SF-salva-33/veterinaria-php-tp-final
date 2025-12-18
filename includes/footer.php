<?php
// includes/footer.php
//completo
?>

    </main> <!-- Cierre del <main> abierto en header.php -->

    <!-- 
      FOOTER
    -->
    <footer class="bg-brand-pale text-gray-700 py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <!-- Columna 1: Logo y Copyright -->
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Puppy Confort</h3>
                    <p class="text-sm">&copy; <?php echo date('Y'); ?> Puppy Confort. <br> Todos los derechos reservados.</p>
                </div>
                
                <!-- Columna 2: Mapa del Sitio -->
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Navegación</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="<?php echo BASE_URL('/pages/clinica.php'); ?>" class="hover:underline">Veterinaria</a></li>
                        <li><a href="<?php echo BASE_URL('/pages/tienda.php'); ?>" class="hover:underline">Tienda</a></li>
                        
                       
                        <li><a href="<?php echo BASE_URL('/pages/peluqueria.php'); ?>"s class="hover:underline">Peluquería</a></li>
                        
                    </ul>
                </div>

                <!-- Columna 3: Ayuda -->
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Ayuda</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="<?php echo BASE_URL('/pages/faq.php'); ?>" class="hover:underline">Preguntas Frecuentes</a></li>
                        <li><a href="<?php echo BASE_URL('/pages/contacto.php'); ?>" class="hover:underline">Contacto</a></li>
                        <li><a href="<?php echo BASE_URL('/pages/sucursales.php'); ?>" class="hover:underline">Sucursales</a></li>
                    </ul>
                </div>

                <!-- Columna 4: Contacto -->
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Contáctanos</h4>
                    <ul class="space-y-2 text-sm">
                        <li>Email: savalos705@gmail.com</li>
                        <li>Tel: 1145288014</li>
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

