<?php
// pages/sucursales.php

// 1. Incluir DB
require_once __DIR__ . '/../config/db.php';

$error_db = '';

// 2. Lógica de la página (Traer sucursales)
try {
    // Consulta para obtener todas las sucursales
    $stmt = $db->query("SELECT * FROM sucursales ORDER BY nombre");
    $sucursales = $stmt->fetchAll();
} catch (PDOException $e) {
    // Manejo de error
    $error_db = "Error al cargar las sucursales: " . $e->getMessage();
    $sucursales = [];
}

// 3. Definir el título de la página
$page_title = 'Nuestras Sucursales - Puppy Confort';

// 4. Incluir el header

require_once __DIR__ . '/../includes/header.php';

?>

<!-- Contenido específico de la página -->
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold text-center text-gray-900 mb-12">Nuestras Sucursales</h1>

    <?php if (!empty($error_db)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">¡Error!</strong>
            <span class="block sm:inline"><?php echo htmlspecialchars($error_db); ?></span>
        </div>
    <?php endif; ?>

    <!-- Grid de Sucursales -->
    <?php if (empty($sucursales) && empty($error_db)): ?>
        <p class="text-center text-gray-600">No hay sucursales registradas en este momento.</p>
        
        <!-- (DEBUG) Mensaje para insertar sucursales -->
        <div class="text-center text-gray-400 mt-8 bg-gray-50 p-4 rounded-lg">
            <p><strong>Nota de Desarrollador:</strong> La base de datos está vacía.</p>
            <p>Ejecuta este SQL en tu base de datos para ver contenido:</p>
            <pre class="text-sm text-left bg-gray-100 p-2 rounded mt-2">INSERT INTO sucursales (nombre, direccion, telefono, email, horario) VALUES ('Sucursal Palermo', 'Av. Santa Fe 1234, CABA', '+54 11 4567-8901', 'palermo@puppyconfort.com', 'Lun-Vie 9:00-20:00');</pre>
        </div>

    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <?php foreach ($sucursales as $sucursal): ?>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden p-6 flex flex-col">
                    <h3 class="text-xl font-semibold mb-3 text-brand-green">
                        <?php echo htmlspecialchars($sucursal['nombre']); ?>
                    </h3>
                    <div class="text-gray-700 space-y-2">
                        <p class="flex items-start">
                            <i data-lucide="map-pin" class="w-4 h-4 mr-2 mt-1 flex-shrink-0"></i>
                            <span><?php echo htmlspecialchars($sucursal['direccion']); ?></span>
                        </p>
                        <p class="flex items-center">
                            <i data-lucide="phone" class="w-4 h-4 mr-2 flex-shrink-0"></i>
                            <span><?php echo htmlspecialchars($sucursal['telefono']); ?></span>
                        </p>
                        <p class="flex items-center">
                            <i data-lucide="mail" class="w-4 h-4 mr-2 flex-shrink-0"></i>
                            <span><?php echo htmlspecialchars($sucursal['email']); ?></span>
                        </p>
                        <p class="flex items-start">
                            <i data-lucide="clock" class="w-4 h-4 mr-2 mt-1 flex-shrink-0"></i>
                            <span class="whitespace-pre-line"><?php echo htmlspecialchars($sucursal['horario']); ?></span>
                        </p>
                    </div>
                    <!-- (Opcional: Mapa) -->
                    <div class="mt-4 pt-4 border-t">
                        <a href="#" class="font-medium text-brand-green hover:underline">Ver en el mapa &rarr;</a>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    <?php endif; ?>

</div>

<?php
// 5. Incluir el footer
require_once __DIR__ . '/../includes/footer.php';
?>