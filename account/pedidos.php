<?php
// account/pedidos.php

// 1. Iniciar sesión e incluir DB
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

// 2. Seguridad: Verificar login
if (!isset($_SESSION['user_id'])) {
    header('Location: /account/login.php');
    exit();
}
$user_id = $_SESSION['user_id'];
$error = '';

// 3. Obtener el historial de pedidos del usuario
try {
    $stmt = $db->prepare(
        "SELECT * FROM pedidos WHERE user_id = ? ORDER BY fecha DESC"
    );
    $stmt->execute([$user_id]);
    $pedidos = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error al cargar tus pedidos: " . $e->getMessage();
    $pedidos = [];
}

// -----------------------------------------------------
// VISTA HTML
// -----------------------------------------------------

$page_title = 'Mis Pedidos - Puppy Confort';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

?>

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold text-gray-900 mb-8">Mis Pedidos</h1>

    <?php if (!empty($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline"><?php echo htmlspecialchars($error); ?></span>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Columna 1: Navegación del Perfil -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                <h3 class="text-lg font-semibold border-b pb-2">Mi Cuenta</h3>
                <ul class="space-y-2 mt-4">
                    <li>
                        <a href="<?php echo BASE_URL('/account/profile.php'); ?>" class="block p-2 rounded-md hover:bg-gray-100">
                            Mi Perfil
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL('/account/direcciones.php'); ?>" class="block p-2 rounded-md hover:bg-gray-100">
                            Mis Direcciones
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL('/account/pedidos.php'); ?>" class="block p-2 rounded-md bg-brand-pale text-brand-green font-semibold">
                            Mis Pedidos
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL('/account/logout.php'); ?>" class="block p-2 rounded-md text-red-600 hover:bg-red-50">
                            Cerrar Sesión
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Columna 2: Lista de Pedidos -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-semibold mb-6">Historial de Pedidos</h2>
                
                <?php if (empty($pedidos) && empty($error)): ?>
                    <div class="text-center text-gray-600 p-6 border rounded-lg">
                        <p>Aún no has realizado ningún pedido.</p>
                        <a href="/pages/tienda.php" class="mt-4 inline-block font-medium text-brand-green hover:underline">
                            Ir a la tienda
                        </a>
                    </div>
                <?php else: ?>
                    <div class="space-y-6">
                        <?php foreach ($pedidos as $pedido): ?>
                            <div class="border rounded-lg p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        Pedido #<?php echo str_pad($pedido['id'], 6, '0', STR_PAD_LEFT); ?>
                                    </h3>
                                    <p class="text-sm text-gray-500">
                                        Fecha: <?php echo date_format(date_create($pedido['fecha']), 'd/m/Y H:i'); ?>
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        Total: <span class="font-medium text-gray-800">$<?php echo number_format($pedido['total'], 2); ?></span>
                                    </p>
                                </div>
                                <div class="mt-4 sm:mt-0 text-left sm:text-right">
                                    <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full
                                        <?php 
                                            switch($pedido['estado']) {
                                                case 'entregado': echo 'bg-green-100 text-green-800'; break;
                                                case 'enviado': echo 'bg-blue-100 text-blue-800'; break;
                                                case 'cancelado': echo 'bg-red-100 text-red-800'; break;
                                                default: echo 'bg-yellow-100 text-yellow-800';
                                            }
                                        ?>">
                                        <?php echo htmlspecialchars(ucfirst($pedido['estado'])); ?>
                                    </span>
                                    <a href="<?php echo base_url('account/pedido_detalle.php?id=' . $pedido['id']); ?>" 
   class="mt-2 block text-sm font-medium text-brand-green hover:underline">
   Ver Detalle
</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php
// 5. Incluir el footer
require_once __DIR__ . '/../includes/footer.php';
?>