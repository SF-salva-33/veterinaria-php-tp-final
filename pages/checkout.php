<?php
// pages/checkout.php

// 1. Iniciar sesión e incluir DB
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

// 2. Seguridad: Login requerido
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . base_url('account/login.php'));
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';

// 3. Obtener los items del carrito para mostrarlos y procesarlos
try {
    $sql = "SELECT p.id as producto_id, p.nombre, p.precio, c.cantidad, p.stock, p.imagen 
            FROM carrito c
            JOIN productos p ON c.producto_id = p.id
            WHERE c.user_id = ?";
    $stmt_cart = $db->prepare($sql);
    $stmt_cart->execute([$user_id]);
    $cart_items = $stmt_cart->fetchAll();

    // 4. Seguridad: Si el carrito está vacío, volver al carrito
    // (AQUÍ ESTABA UNO DE LOS PROBLEMAS: faltaba base_url)
    if (empty($cart_items)) {
        header('Location: ' . base_url('pages/carrito.php'));
        exit();
    }

    // Calcular totales
    $subtotal = 0;
    foreach ($cart_items as $item) {
        $subtotal += $item['precio'] * $item['cantidad'];
    }
    $envio = 5.00; // Envío fijo
    $total = $subtotal + $envio;

    // 5. Obtener datos del usuario y sus direcciones
    $stmt_user = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt_user->execute([$user_id]);
    $user = $stmt_user->fetch();

    $stmt_addr = $db->prepare("SELECT * FROM direcciones WHERE user_id = ?");
    $stmt_addr->execute([$user_id]);
    $direcciones = $stmt_addr->fetchAll();
    $direccion_defecto = $direcciones[0] ?? null;

} catch (PDOException $e) {
    $error = "Error al preparar el checkout: " . $e->getMessage();
    $cart_items = []; 
}


// -----------------------------------------------------
// 6. PROCESAMIENTO DEL PEDIDO
// -----------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email_form = $_POST['email'] ?? $user['email'];
    // Aquí podrías capturar más datos del formulario si quisieras guardar la dirección nueva
    $metodo_pago = "Tarjeta (Simulado)"; 
    
    $db->beginTransaction();
    try {
        // Paso 1: Crear el Pedido
        $stmt_pedido = $db->prepare(
            "INSERT INTO pedidos (user_id, total, estado, metodo_pago, direccion_id, envio)
             VALUES (?, ?, 'pagado', ?, ?, ?)"
        );
        // Nota: Asignamos NULL a direccion_id por simplicidad, pero idealmente usarías el ID seleccionado
        $stmt_pedido->execute([$user_id, $total, $metodo_pago, $direccion_defecto['id'] ?? null, $envio]);
        
        $pedido_id = $db->lastInsertId();

        // Paso 2: Mover items y descontar stock
        foreach ($cart_items as $item) {
            $stmt_item = $db->prepare(
                "INSERT INTO pedido_items (pedido_id, producto_id, cantidad, precio_unitario)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt_item->execute([$pedido_id, $item['producto_id'], $item['cantidad'], $item['precio']]);
            
            $stmt_stock = $db->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
            $stmt_stock->execute([$item['cantidad'], $item['producto_id']]);
        }
        
        // Paso 3: Vaciar el carrito
        $stmt_clear_cart = $db->prepare("DELETE FROM carrito WHERE user_id = ?");
        $stmt_clear_cart->execute([$user_id]);

        // Paso 4: Confirmar transacción
        $db->commit();
        
        // Paso 5: Redirigir a Éxito (CORREGIDO)
        // Usamos base_url() para que la ruta sea /veterinaria/pages/pedido_confirmado.php
        header('Location: ' . base_url('pages/pedido_confirmado.php?id=' . $pedido_id));
        exit();

    } catch (Exception $e) {
        $db->rollBack();
        $error = "Error al procesar tu pedido: " . $e->getMessage();
    }
}


// -----------------------------------------------------
// VISTA HTML
// -----------------------------------------------------
$page_title = 'Checkout - Puppy Confort';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .bg-brand-green { background-color: #00D969; }
        .text-brand-green { color: #00D969; }
    </style>
</head>
<body class="bg-gray-50">

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        <!-- Encabezado -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">
                <a href="<?php echo base_url('index.php'); ?>">Puppy Confort</a>
            </h1>
            <a href="<?php echo base_url('pages/carrito.php'); ?>" class="text-brand-green hover:underline font-medium">&larr; Volver al Carrito</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                <span class="block sm:inline"><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12">
            
            <!-- Columna Izquierda: Formulario -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6 md:p-8">
                <!-- CORREGIDO: Action del formulario usando base_url() -->
                <form action="<?php echo base_url('pages/checkout.php'); ?>" method="POST" class="space-y-8">
                    
                    <!-- 1. Contacto -->
                    <section>
                        <h2 class="text-xl font-semibold mb-4 border-b pb-2">Información de Contacto</h2>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 text-gray-600" readonly>
                        </div>
                    </section>

                    <!-- 2. Dirección -->
                    <section>
                        <h2 class="text-xl font-semibold mb-4 border-b pb-2">Dirección de Envío</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nombre</label>
                                <input type="text" value="<?php echo htmlspecialchars($user['nombre']); ?>" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100" readonly>
                            </div>
                             <div>
                                <label class="block text-sm font-medium text-gray-700">Apellido</label>
                                <input type="text" value="<?php echo htmlspecialchars($user['apellido']); ?>" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100" readonly>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Calle y Número</label>
                                <input type="text" name="calle" value="<?php echo htmlspecialchars($direccion_defecto['calle'] ?? ''); ?>" required
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-brand-green focus:border-brand-green">
                            </div>
                             <div>
                                <label class="block text-sm font-medium text-gray-700">Ciudad</label>
                                <input type="text" name="ciudad" value="<?php echo htmlspecialchars($direccion_defecto['ciudad'] ?? ''); ?>" required
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-brand-green focus:border-brand-green">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Provincia</label>
                                <input type="text" name="provincia" value="<?php echo htmlspecialchars($direccion_defecto['provincia'] ?? ''); ?>" required
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-brand-green focus:border-brand-green">
                            </div>
                             <div>
                                <label class="block text-sm font-medium text-gray-700">Código Postal</label>
                                <input type="text" name="codigo_postal" value="<?php echo htmlspecialchars($direccion_defecto['codigo_postal'] ?? ''); ?>" required
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-brand-green focus:border-brand-green">
                            </div>
                        </div>
                    </section>
                    
                    <!-- 3. Pago -->
                    <section>
                        <h2 class="text-xl font-semibold mb-4 border-b pb-2">Método de Pago</h2>
                        <div class="border border-gray-300 rounded-md p-4 bg-gray-50">
                            <p class="font-semibold text-gray-800">Tarjeta de Crédito (Simulación)</p>
                            <p class="text-sm text-gray-500 mt-1">
                                Al confirmar, se procesará el pedido inmediatamente.
                            </p>
                        </div>
                    </section>

                    <div class="text-right pt-4">
                        <button type="submit" class="w-full sm:w-auto bg-brand-green text-white px-8 py-3 rounded-full font-bold text-lg hover:opacity-90 transition-opacity shadow-md">
                            Confirmar y Pagar
                        </button>
                    </div>

                </form>
            </div>

            <!-- Columna Derecha: Resumen -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6 sticky top-8">
                    <h2 class="text-xl font-semibold border-b pb-3 mb-6">Resumen</h2>
                    
                    <div class="space-y-4 max-h-64 overflow-y-auto pr-2 mb-6 custom-scrollbar">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="flex items-center space-x-4">
                                <div class="relative flex-shrink-0">
                                    <img src="<?php echo !empty($item['imagen']) ? htmlspecialchars($item['imagen']) : 'https://placehold.co/100x100/f5f5f4/3f3f46?text=IMG'; ?>" 
                                         class="w-14 h-14 object-contain rounded bg-gray-100 border">
                                    <span class="absolute -top-2 -right-2 bg-brand-green text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">
                                        <?php echo $item['cantidad']; ?>
                                    </span>
                                </div>
                                <div class="flex-grow min-w-0">
                                    <h3 class="text-sm font-medium text-gray-900 truncate"><?php echo htmlspecialchars($item['nombre']); ?></h3>
                                </div>
                                <div class="text-sm font-semibold text-gray-800">
                                    $<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="space-y-3 text-sm border-t pt-4">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span>$<?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Envío</span>
                            <span>$<?php echo number_format($envio, 2); ?></span>
                        </div>
                        <div class="flex justify-between text-xl font-bold text-gray-900 border-t pt-4 mt-2">
                            <span>Total</span>
                            <span>$<?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>
</html>