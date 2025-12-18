<?php
// pages/contacto.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

$error = '';
$success = '';
$nombre = '';
$email = '';
$mensaje = '';

// 1. Procesar el formulario POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $mensaje = trim($_POST['mensaje']);

    // 2. Validar
    if (empty($nombre) || empty($email) || empty($mensaje)) {
        $error = 'Todos los campos son obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El email no es válido.';
    } else {
        // 3. Insertar en la base de datos
        try {
            $stmt = $db->prepare(
                "INSERT INTO contacto_mensajes (nombre, email, mensaje) 
                 VALUES (?, ?, ?)"
            );
            $stmt->execute([$nombre, $email, $mensaje]);
            
            $success = '¡Mensaje enviado con éxito! Te responderemos a la brevedad.';
            
            // Limpiar formulario
            $nombre = '';
            $email = '';
            $mensaje = '';

        } catch (PDOException $e) {
            $error = 'Error al enviar el mensaje: ' . $e->getMessage();
        }
    }
}

// 4. Definir el título de la página
$page_title = 'Contacto - Puppy Confort';

// 5. Incluir el header
require_once __DIR__ . '/../includes/header.php';

?>

<!-- Contenido específico de la página -->
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold text-center text-gray-900 mb-12">Contacto</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        
        <!-- Columna 1: Formulario -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-semibold mb-6">Envíanos un mensaje</h2>

            <!-- Mensajes de Éxito o Error -->
            <?php if (!empty($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <span class="block sm:inline"><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <span class="block sm:inline"><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <form action="/pages/contacto.php" method="POST" class="space-y-6">
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre Completo*</label>
                    <input type="text" name="nombre" id="nombre" required
                           value="<?php echo htmlspecialchars($nombre); ?>"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-brand-green focus:border-brand-green">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email*</label>
                    <input type="email" name="email" id="email" required
                           value="<?php echo htmlspecialchars($email); ?>"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-brand-green focus:border-brand-green">
                </div>
                <div>
                    <label for="mensaje" class="block text-sm font-medium text-gray-700">Mensaje*</label>
                    <textarea name="mensaje" id="mensaje" rows="6" required
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-brand-green focus:border-brand-green"><?php echo htmlspecialchars($mensaje); ?></textarea>
                </div>
                <div class="text-right">
                    <button type="submit" class="bg-brand-green text-white px-6 py-2 rounded-full font-semibold hover:bg-opacity-90 transition-all">
                        Enviar Mensaje
                    </button>
                </div>
            </form>
        </div>

        <!-- Columna 2: Info y Mapa (Placeholder) -->
        <div class="space-y-8">
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h3 class="text-xl font-semibold mb-4 text-brand-green">Información de Contacto</h3>
                <div class="text-gray-700 space-y-2">
                    <p class="flex items-center">
                        <i data-lucide="mail" class="w-4 h-4 mr-2 flex-shrink-0"></i>
                        <span>info@puppyconfort.com</span>
                    </p>
                    <p class="flex items-center">
                        <i data-lucide="phone" class="w-4 h-4 mr-2 flex-shrink-0"></i>
                        <span>+123 456 7890</span>
                    </p>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <!-- Placeholder de Mapa -->
                <div class="w-full h-80 bg-gray-200 flex items-center justify-center text-gray-500">
                    <i data-lucide="map" class="w-12 h-12"></i>
                    <span class="ml-4">Simulación de Google Maps</span>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
// 6. Incluir el footer
require_once __DIR__ . '/../includes/footer.php';
?>