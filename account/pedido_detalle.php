<?php
// account/pedido_detalle.php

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
$pedido_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

// 3. Obtener Datos del Pedido (Cabecera)
// IMPORTANTE: Agregamos "AND user_id = ?" para que nadie pueda ver pedidos ajenos cambiando la URL.
try {
    $stmt = $db->prepare("
        SELECT p.*, d.calle, d.numero, d.ciudad, d.provincia, d.codigo_postal 
        FROM pedidos p
        LEFT JOIN direcciones d ON p.direccion_id = d.id
        WHERE p.id = ? AND p.user_id = ?
    ");
    $stmt->execute([$pedido_id, $user_id]);
    $pedido = $stmt->fetch();

    if (!$pedido) {
        // Si no existe o no es tuyo, volvemos a la lista
        header('Location: ' . base_url('account/pedidos.php'));
        exit();
    }

    // 4. Obtener los Items del Pedido (Productos)
    $stmtItems = $db->prepare("
        SELECT pi.*, pr.nombre, pr.imagen, pr.marca 
        FROM pedido_items pi
        JOIN productos pr ON pi.producto_id = pr.id
        WHERE pi.pedido_id = ?
    ");
    $stmtItems->execute([$pedido_id]);
    $items = $stmtItems->fetchAll();

} catch (PDOException $e) {
    $error = "Error al cargar el detalle: " . $e->getMessage();
}

$page_title = 'Detalle del Pedido #' . str_pad($pedido_id, 6, '0', STR_PAD_LEFT);
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <a href="<?php echo base_url('account/pedidos.php'); ?>" class="inline-flex items-center text-brand-green hover:underline mb-6">
        <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i> Volver a Mis Pedidos
    </a>

    <h1 class="text-3xl font-bold text-gray-900 mb-2">
        Pedido #<?php echo str_pad($pedido['id'], 6, '0', STR_PAD_LEFT); ?>
    </h1>
    <p class="text-gray-500 mb-8">
        Realizado el <?php echo date_format(date_create($pedido['fecha']), 'd/m/Y a las H:i'); ?>
    </p>

    <?php if (!empty($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-lg p-6 overflow-hidden">
                <h2 class="text-xl font-semibold mb-4 border-b pb-2">Artículos</h2>
                
                <div class="space-y-4">
                    <?php foreach ($items as $item): ?>
                        <div class="flex items-center justify-between border-b pb-4 last:border-b-0 last:pb-0">
                            <div class="flex items-center space-x-4">
                                <img src="<?php echo !empty($item['imagen']) ? htmlspecialchars($item['imagen']) : 'https://placehold.co/100x100/f5f5f4/3f3f46?text=IMG'; ?>" 
                                     alt="<?php echo htmlspecialchars($item['nombre']); ?>"
                                     class="w-16 h-16 object-contain rounded bg-gray-50">
                                
                                <div>
                                    <h3 class="font-medium text-gray-900"><?php echo htmlspecialchars($item['nombre']); ?></h3>
                                    <p class="text-sm text-gray-500"><?php echo htmlspecialchars($item['marca']); ?></p>
                                    <p class="text-xs text-gray-400">Cantidad: <?php echo $item['cantidad']; ?> x $<?php echo number_format($item['precio_unitario'], 2); ?></p>
                                </div>
                            </div>
                            <div class="font-semibold text-gray-800">
                                $<?php echo number_format($item['cantidad'] * $item['precio_unitario'], 2); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1 space-y-6">
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-semibold mb-4 border-b pb-2">Resumen</h2>
                
                <div class="mb-4">
                    <span class="block text-sm text-gray-500">Estado del Pedido:</span>
                    <span class="inline-block mt-1 px-3 py-1 text-sm font-semibold rounded-full
                        <?php 
                            switch($pedido['estado']) {
                                case 'entregado': echo 'bg-green-100 text-green-800'; break;
                                case 'enviado': echo 'bg-blue-100 text-blue-800'; break;
                                case 'cancelado': echo 'bg-red-100 text-red-800'; break;
                                default: echo 'bg-yellow-100 text-yellow-800';
                            }
                        ?>">
                        <?php echo ucfirst($pedido['estado']); ?>
                    </span>
                </div>

                <div class="space-y-2 text-sm border-t pt-4">
                    <div class="flex justify-between">
                        <span>Subtotal (aprox):</span>
                        <span>$<?php echo number_format($pedido['total'] - $pedido['envio'], 2); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Envío:</span>
                        <span>$<?php echo number_format($pedido['envio'], 2); ?></span>
                    </div>
                    <div class="flex justify-between text-xl font-bold text-gray-900 border-t pt-2 mt-2">
                        <span>Total Pagado:</span>
                        <span>$<?php echo number_format($pedido['total'], 2); ?></span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-semibold mb-4 border-b pb-2">Datos de Envío</h2>
                <?php if ($pedido['direccion_id']): ?>
                    <p class="text-gray-700 font-medium">
                        <?php echo htmlspecialchars($pedido['calle']); ?> 
                        <?php echo htmlspecialchars($pedido['numero']); ?>
                    </p>
                    <p class="text-gray-600">
                        <?php echo htmlspecialchars($pedido['ciudad']); ?>, 
                        <?php echo htmlspecialchars($pedido['provincia']); ?>
                    </p>
                    <p class="text-gray-600">CP: <?php echo htmlspecialchars($pedido['codigo_postal']); ?></p>
                <?php else: ?>
                    <p class="text-gray-500 italic">No se especificó dirección registrada (posiblemente retiro en tienda o dirección eliminada).</p>
                <?php endif; ?>
                
                <div class="mt-4 pt-4 border-t">
                    <p class="text-sm text-gray-500">Método de Pago:</p>
                    <p class="font-medium text-gray-800"><?php echo htmlspecialchars($pedido['metodo_pago']); ?></p>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>