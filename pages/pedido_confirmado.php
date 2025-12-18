<?php
// pages/pedido_confirmado.php
// Página de "Gracias"

// 1. Iniciar sesión e incluir DB
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
;

// 2. Seguridad: Verificar que el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header('Location: /account/login.php');
    exit();
}
$user_id = $_SESSION['user_id'];
$user_nombre = $_SESSION['user_nombre'] ?? 'Cliente';

// 3. Obtener el ID del pedido desde la URL
$pedido_id = $_GET['id'] ?? 0;
$pedido_id = filter_var($pedido_id, FILTER_VALIDATE_INT);

if ($pedido_id === 0) {
    // Si no hay ID, no mostrar nada
    header('Location: /index.php');
    exit();
}

// (En un caso real, verificaríamos que este $pedido_id
// pertenece al $user_id de la sesión antes de mostrarlo)


// -----------------------------------------------------
// VISTA HTML
// -----------------------------------------------------

$page_title = '¡Pedido Confirmado! - Puppy Confort';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-24">
    <div class="text-center bg-white p-12 rounded-xl shadow-lg max-w-2xl mx-auto">
        <i data-lucide="check-circle" class="w-24 h-24 mx-auto text-brand-green"></i>
        
        <h1 class="text-4xl font-bold text-gray-900 mt-6">¡Gracias por tu compra, <?php echo htmlspecialchars($user_nombre); ?>!</h1>
        
        <p class="text-lg text-gray-600 mt-4">
            Tu pedido ha sido confirmado exitosamente.
        </p>
        
        <p class="text-xl font-semibold text-gray-800 mt-8">
            Tu número de pedido es:
            <span class="text-brand-green font-bold">#<?php echo str_pad($pedido_id, 6, '0', STR_PAD_LEFT); ?></span>
        </p>
        
        <p class="mt-4 text-gray-600">
            Hemos enviado la confirmación y los detalles a tu email.
            Puedes ver el estado de tu pedido en la sección "Mis Pedidos".
        </p>

        <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4">

            <a href="<?php echo BASE_URL('/pages/tienda.php'); ?>"            
            class="inline-block bg-gray-200 text-gray-800 px-8 py-3 rounded-full font-semibold hover:bg-gray-300 transition-all">
                Seguir Comprando
            </a>

            
            <a href="<?php echo BASE_URL('/account/pedidos.php'); ?>" class="inline-block bg-brand-green text-black px-8 py-3 rounded-full font-semibold hover:bg-opacity-90 transition-all shadow-lg">
                Ver Mis Pedidos
            </a>
        </div>
    </div>
</div>

<?php
// 5. Incluir el footer
require_once __DIR__ . '/../includes/footer.php';
?>