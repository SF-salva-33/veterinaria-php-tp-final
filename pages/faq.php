<?php
// pages/faq.php

// 1. Incluir DB
require_once __DIR__ . '/../config/db.php';

$error_db = '';

// 2. Lógica de la página (Traer FAQs)
try {
    // Consulta para obtener todas las FAQs
    $stmt = $db->query("SELECT * FROM preguntas_frecuentes");
    $faqs = $stmt->fetchAll();
} catch (PDOException $e) {
    // Manejo de error
    $error_db = "Error al cargar las preguntas: " . $e->getMessage();
    $faqs = [];
}

// 3. Definir el título de la página
$page_title = 'Preguntas Frecuentes - Puppy Confort';

// 4. Incluir el header
require_once __DIR__ . '/../includes/header.php';

?>

<!-- Contenido específico de la página -->
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold text-center text-gray-900 mb-12">Preguntas Frecuentes</h1>

    <?php if (!empty($error_db)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?php echo htmlspecialchars($error_db); ?></span>
        </div>
    <?php endif; ?>

    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg p-6 md:p-8">
        <?php if (empty($faqs) && empty($error_db)): ?>
            <p class="text-center text-gray-600">No hay preguntas frecuentes registradas en este momento.</p>
            
            <!-- (DEBUG) Mensaje para insertar FAQs -->
            <div class="text-center text-gray-400 mt-8 bg-gray-50 p-4 rounded-lg">
                <p><strong>Nota de Desarrollador:</strong> La base de datos está vacía.</p>
                <p>Ejecuta este SQL para ver contenido:</p>
                <pre class="text-sm text-left bg-gray-100 p-2 rounded mt-2">INSERT INTO preguntas_frecuentes (pregunta, respuesta) VALUES ('¿Qué métodos de pago aceptan?', 'Aceptamos todas las tarjetas de crédito y débito, así como Mercado Pago.');</pre>
            </div>

        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($faqs as $faq): ?>
                    <!-- Usamos <details> para un acordeón simple sin JS -->
                    <details class="group border-b last:border-b-0 py-2">
                        <summary class="flex justify-between items-center font-semibold text-lg text-gray-800 p-4 cursor-pointer list-none">
                            <span><?php echo htmlspecialchars($faq['pregunta']); ?></span>
                            <span class="group-open:hidden">
                                <i data-lucide="plus" class="w-5 h-5"></i>
                            </span>
                            <span class="hidden group-open:inline">
                                <i data-lucide="minus" class="w-5 h-5"></i>
                            </span>
                        </summary>
                        <div class="p-4 bg-gray-50 rounded-b-md">
                            <!-- nl2br para respetar saltos de línea en la respuesta -->
                            <p class="text-gray-700 leading-relaxed">
                                <?php echo nl2br(htmlspecialchars($faq['respuesta'])); ?>
                            </p>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// 5. Incluir el footer
require_once __DIR__ . '/../includes/footer.php';
?>