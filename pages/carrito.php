<?php
// pages/carrito.php

// 1. Iniciar sesión e incluir DB
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

// 2. Verificar que el usuario está logueado
if (!isset($_SESSION['user_id'])) {
header('Location: ' . base_url('pages/carrito.php'));
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$subtotal = 0;
$envio = 5.00; // Valor fijo para el envío por ahora
$total = 0;

// 3. Procesar acciones (Actualizar o Eliminar)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';
    $producto_id = $_POST['producto_id'] ?? 0;
    
    // Sanitización
    $producto_id = filter_var($producto_id, FILTER_VALIDATE_INT);

    if ($producto_id > 0) {
        try {
            if ($action == 'update') {
                $cantidad = $_POST['cantidad'] ?? 1;
                $cantidad = filter_var($cantidad, FILTER_VALIDATE_INT);
                
                if ($cantidad > 0) {
                    $stmt = $db->prepare("UPDATE carrito SET cantidad = ? WHERE user_id = ? AND producto_id = ?");
                    $stmt->execute([$cantidad, $user_id, $producto_id]);
                } else {
                    // Si la cantidad es 0 o menos, lo eliminamos
                    $stmt = $db->prepare("DELETE FROM carrito WHERE user_id = ? AND producto_id = ?");
                    $stmt->execute([$user_id, $producto_id]);
                }

            } elseif ($action == 'remove') {
                $stmt = $db->prepare("DELETE FROM carrito WHERE user_id = ? AND producto_id = ?");
                $stmt->execute([$user_id, $producto_id]);
            }
            
            // Redirigir a la misma página para evitar re-envío de formulario
            header('Location: ' . base_url('pages/carrito.php'));

            exit();
            
        } catch (PDOException $e) {
            $error = "Error al actualizar el carrito: " . $e->getMessage();
        }
    }
}

// 4. Obtener los items del carrito (después de cualquier actualización)
try {
    // Usamos JOIN para obtener la info del producto
    $sql = "SELECT p.id, p.nombre, p.marca, p.precio, p.imagen, c.cantidad 
            FROM carrito c
            JOIN productos p ON c.producto_id = p.id
            WHERE c.user_id = ?";
            
    $stmt = $db->prepare($sql);
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll();

    // Calcular subtotal
    foreach ($cart_items as $item) {
        $subtotal += $item['precio'] * $item['cantidad'];
    }
    $total = $subtotal + $envio;

} catch (PDOException $e) {
    $error = "Error al cargar tu carrito: " . $e->getMessage();
    $cart_items = [];
}


// -----------------------------------------------------
// VISTA HTML
// -----------------------------------------------------

$page_title = 'Tu Carrito - Puppy Confort';
require_once __DIR__ . '/../includes/header.php';

?>

<div class="bg-gray-50 min-h-[calc(100vh-200px)] py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-center text-gray-900 mb-8">Tu Carrito de Compras</h1>

        <?php if (!empty($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                <span class="block sm:inline"><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <?php if (empty($cart_items)): ?>
            <!-- CARRITO VACÍO -->
            <div class="text-center bg-white p-12 rounded-xl shadow-lg">
                <i data-lucide="shopping-cart" class="w-16 h-16 mx-auto text-gray-400"></i>
                <h2 class="text-2xl font-semibold mt-4">Tu carrito está vacío</h2>
                <p class="text-gray-600 mt-2">Parece que aún no has añadido productos.</p>
                <a href="<?php echo base_url('pages/tienda.php'); ?>" class="mt-6 inline-block bg-brand-green text-black px-8 py-3 rounded-full font-semibold text-lg hover:bg-opacity-90 transition-all shadow-lg">
    Ir a la Tienda
</a>
            </div>
        <?php else: ?>
            <!-- CARRITO CON ITEMS -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Columna Izquierda: Lista de Productos -->
                <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6 space-y-6">
                    
                    <?php foreach ($cart_items as $item): ?>
                        <div class="flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-6 border-b pb-6 last:border-b-0">
                            <!-- Imagen -->
                            <img src="<?php echo !empty($item['imagen']) ? htmlspecialchars($item['imagen']) : 'https://placehold.co/100x100/f5f5f4/3f3f46?text=Producto'; ?>" 
                                 alt="<?php echo htmlspecialchars($item['nombre']); ?>"
                                 class="w-24 h-24 object-contain rounded-lg bg-brand-cream">
                            
                            <!-- Detalles -->
                            <div class="flex-grow text-center sm:text-left">
                                <h3 class="text-lg font-semibold"><?php echo htmlspecialchars($item['nombre']); ?></h3>
                                <p class="text-sm text-gray-500"><?php echo htmlspecialchars($item['marca']); ?></p>
                                <p class="text-md font-semibold text-gray-900 mt-1">$<?php echo number_format($item['precio'], 2); ?></p>
                            </div>

                            <!-- Formularios de Cantidad y Eliminar -->
                            <div class="flex items-center space-x-4">
                                <!-- Formulario Actualizar Cantidad -->
                                <form action="<?php echo BASE_URL('/pages/carrito.php'); ?>" method="POST" class="flex items-center">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="producto_id" value="<?php echo $item['id']; ?>">
                                    <label for="cantidad-<?php echo $item['id']; ?>" class="sr-only">Cant:</label>
                                    <input type="number" name="cantidad" id="cantidad-<?php echo $item['id']; ?>" 
                                           value="<?php echo $item['cantidad']; ?>" min="1" max="99"
                                           class="w-16 p-2 border rounded-md text-center">
                                    <button type="submit" class="ml-2 text-xs text-gray-500 hover:text-brand-green" title="Actualizar">
                                        <i data-lucide="check" class="w-5 h-5"></i>
                                    </button>
                                </form>
                                
                                <!-- Formulario Eliminar Item -->
                                <form action="<?php echo BASE_URL; ?>/pages/carrito.php" method="POST">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="producto_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" class="text-red-500 hover:text-red-700" title="Eliminar">
                                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Subtotal por item -->
                            <div class="w-20 text-right font-semibold">
                                $<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                
                </div>

                <!-- Columna Derecha: Resumen de Orden -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                        <h2 class="text-2xl font-semibold border-b pb-3 mb-6">Resumen de Orden</h2>
                        
                        <div class="space-y-4 text-lg">
                            <div class="flex justify-between">
                                <span>Subtotal:</span>
                                <span>$<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Envío (Estándar):</span>
                                <span>$<?php echo number_format($envio, 2); ?></span>
                            </div>
                            <div class="flex justify-between text-2xl font-bold text-gray-900 border-t pt-4 mt-4">
                                <span>Total:</span>
                                <span>$<?php echo number_format($total, 2); ?></span>
                            </div>
                        </div>

                        <!-- Botón para ir al Checkout (la página de la foto 2) -->
                        <a href="<?php echo BASE_URL; ?>/pages/checkout.php" class="mt-8 w-full inline-block bg-brand-green text-black text-center px-8 py-3 rounded-full font-semibold text-lg hover:bg-opacity-90 transition-all shadow-lg">
                            Proceder al Pago
                        </a>
                      
                    </div>
                </div>

            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// 5. Incluir el footer
require_once __DIR__ . '/../includes/footer.php';
?>