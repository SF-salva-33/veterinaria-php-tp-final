<?php
// account/direcciones.php

// 1. Iniciar sesión e incluir DB
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';





// 2. Seguridad: Verificar login
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . base_url('account/login.php'));
    exit();
}
$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// 3. Procesar formularios (Añadir o Eliminar)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        if (isset($_POST['action']) && $_POST['action'] == 'add') {
            // Añadir nueva dirección
            $calle = trim($_POST['calle']);
            $numero = trim($_POST['numero']) ?: null;
            $ciudad = trim($_POST['ciudad']);
            $provincia = trim($_POST['provincia']);
            $codigo_postal = trim($_POST['codigo_postal']);
            $referencia = trim($_POST['referencia']) ?: null;
            
            if (empty($calle) || empty($ciudad) || empty($provincia) || empty($codigo_postal)) {
                $error = 'Por favor, completa los campos obligatorios (calle, ciudad, provincia, código postal).';
            } else {
                $stmt = $db->prepare(
                    "INSERT INTO direcciones (user_id, calle, numero, ciudad, provincia, codigo_postal, referencia)
                     VALUES (?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->execute([$user_id, $calle, $numero, $ciudad, $provincia, $codigo_postal, $referencia]);
                $success = '¡Dirección añadida con éxito!';
            }
        }
        
        if (isset($_POST['action']) && $_POST['action'] == 'delete') {
            // Eliminar dirección
            $direccion_id = $_POST['direccion_id'];
            
            // Verificación de seguridad: Asegurarse de que el user_id
            // coincide con el dueño de la dirección.
            $stmt = $db->prepare("DELETE FROM direcciones WHERE id = ? AND user_id = ?");
            $stmt->execute([$direccion_id, $user_id]);
            
            if ($stmt->rowCount() > 0) {
                $success = 'Dirección eliminada.';
            } else {
                $error = 'No se pudo eliminar la dirección.';
            }
        }
    } catch (PDOException $e) {
        $error = "Error al gestionar las direcciones: " . $e->getMessage();
    }
}

// 4. Obtener las direcciones guardadas (refrescadas)
try {
    $stmt = $db->prepare("SELECT * FROM direcciones WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $direcciones = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error al cargar tus direcciones: " . $e->getMessage();
    $direcciones = [];
}

// -----------------------------------------------------
// VISTA HTML
// -----------------------------------------------------

$page_title = 'Mis Direcciones - Puppy Confort';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

?>

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold text-gray-900 mb-8">Mis Direcciones</h1>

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

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Columna 1: Navegación del Perfil -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                <h3 class="text-lg font-semibold border-b pb-2">Mi Cuenta</h3>
                <ul class="space-y-2 mt-4">
    <li>
        <a href="<?php echo base_url('account/profile.php'); ?>" class="block p-2 rounded-md hover:bg-gray-100">
            Mi Perfil
        </a>
    </li>
    <li>
        <a href="<?php echo base_url('account/direcciones.php'); ?>" class="block p-2 rounded-md bg-brand-pale text-brand-green font-semibold">
            Mis Direcciones
        </a>
    </li>
    <li>
        <a href="<?php echo base_url('account/pedidos.php'); ?>" class="block p-2 rounded-md hover:bg-gray-100">
            Mis Pedidos
        </a>
    </li>
    <li>
        <a href="<?php echo base_url('account/logout.php'); ?>" class="block p-2 rounded-md text-red-600 hover:bg-red-50">
            Cerrar Sesión
        </a>
    </li>
</ul>
            </div>
        </div>

        <!-- Columna 2: Contenido (Direcciones) -->
        <div class="md:col-span-2 space-y-8">
            
            <!-- 1. Direcciones Guardadas -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-semibold mb-6">Direcciones Guardadas</h2>
                
                <?php if (empty($direcciones) && empty($error)): ?>
                    <p class="text-gray-600">No tienes ninguna dirección guardada.</p>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($direcciones as $dir): ?>
                            <div class="border rounded-lg p-4 flex justify-between items-start">
                                <div>
                                    <p class="font-semibold text-gray-800">
                                        <?php echo htmlspecialchars($dir['calle']); ?>, <?php echo htmlspecialchars($dir['numero']); ?>
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <?php echo htmlspecialchars($dir['ciudad']); ?>, <?php echo htmlspecialchars($dir['provincia']); ?> (CP: <?php echo htmlspecialchars($dir['codigo_postal']); ?>)
                                    </p>
                                    <?php if (!empty($dir['referencia'])): ?>
                                        <p class="text-xs text-gray-500 italic mt-1">Ref: <?php echo htmlspecialchars($dir['referencia']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <!-- Formulario para Eliminar -->
                                <form action="<?php echo base_url('account/direcciones.php'); ?>" method="POST" class="ml-4">
                                    <form action="<?php echo base_url('account/profile.php'); ?>" method="POST">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="direccion_id" value="<?php echo $dir['id']; ?>">
                                    <button type="submit" class="text-red-500 hover:text-red-700" title="Eliminar">
                                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- 2. Formulario para Añadir Dirección -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-semibold mb-6">Añadir Nueva Dirección</h2>
                <form action="<?php echo base_url('account/direcciones.php'); ?>" method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="calle" class="block text-sm font-medium text-gray-700">Calle*</label>
                            <input type="text" name="calle" id="calle" required
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-brand-green focus:border-brand-green">
                        </div>
                        <div>
                            <label for="numero" class="block text-sm font-medium text-gray-700">Número / Depto</label>
                            <input type="text" name="numero" id="numero"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-brand-green focus:border-brand-green">
                        </div>
                        <div>
                            <label for="ciudad" class="block text-sm font-medium text-gray-700">Ciudad*</label>
                            <input type="text" name="ciudad" id="ciudad" required
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-brand-green focus:border-brand-green">
                        </div>
                        <div>
                            <label for="provincia" class="block text-sm font-medium text-gray-700">Provincia*</label>
                            <input type="text" name="provincia" id="provincia" required
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-brand-green focus:border-brand-green">
                        </div>
                        <div>
                            <label for="codigo_postal" class="block text-sm font-medium text-gray-700">Código Postal*</label>
                            <input type="text" name="codigo_postal" id="codigo_postal" required
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-brand-green focus:border-brand-green">
                        </div>
                        <div class="sm:col-span-2">
                             <label for="referencia" class="block text-sm font-medium text-gray-700">Referencia (ej. "Casa verde")</label>
                            <input type="text" name="referencia" id="referencia"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-brand-green focus:border-brand-green">
                        </div>
                    </div>
                    
                    <div class="text-right pt-4">
                        <button type="submit" class="bg-brand-green text-white px-6 py-2 rounded-full font-semibold hover:bg-opacity-90 transition-all">
                            Guardar Dirección
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<?php
// 5. Incluir el footer
require_once __DIR__ . '/../includes/footer.php';
?>
