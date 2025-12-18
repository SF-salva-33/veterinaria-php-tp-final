<?php
// account/profile.php
// AÑADIDA LÓGICA DE ACTUALIZACIÓN (POST)

// 1. Iniciar sesión e incluir DB
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

// 2. Seguridad: Verificar que el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header('Location: /account/login.php');
    exit();
}
$user_id = $_SESSION['user_id'];
$error = '';
$success = ''; // Mensaje de éxito

// 3. (NUEVO) Procesar formulario de actualización de perfil
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update_profile') {
    // Recoger datos
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $telefono = trim($_POST['telefono']) ?: null; // Guardar null si está vacío

    // Validar
    if (empty($nombre) || empty($apellido)) {
        $error = 'El nombre y el apellido no pueden estar vacíos.';
    } else {
        try {
            // Actualizar en la DB
            $stmt_update = $db->prepare(
                "UPDATE users SET nombre = ?, apellido = ?, telefono = ? WHERE id = ?"
            );
            $stmt_update->execute([$nombre, $apellido, $telefono, $user_id]);
            
            // Actualizar el nombre en la sesión
            $_SESSION['user_nombre'] = $nombre;
            $success = '¡Perfil actualizado con éxito!';

        } catch (PDOException $e) {
            $error = "Error al actualizar el perfil: " . $e->getMessage();
        }
    }
}

// 4. Obtener la información del usuario (refrescada)
try {
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        header('Location: /account/logout.php');
        exit();
    }
    
    // El nombre para el saludo se toma de la sesión
    $user_nombre = $_SESSION['user_nombre'];

} catch (PDOException $e) {
    $error = "Error al cargar tu perfil: " . $e->getMessage();
    // (Si $user no se define, el HTML fallará, así que salimos)
    if (!isset($user)) {
        die("Error crítico al cargar datos de usuario.");
    }
}


// -----------------------------------------------------
// VISTA HTML
// -----------------------------------------------------

$page_title = 'Mi Perfil - Puppy Confort';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';





?>

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold text-gray-900 mb-4">
        ¡Bienvenido, <?php echo htmlspecialchars($user_nombre); ?>!
    </h1>
    <p class="text-xl text-gray-600 mb-8">
        Desde tu perfil podrás gestionar tu información, direcciones y ver tus pedidos.
    </p>

    <!-- (NUEVO) Mensajes de Éxito o Error -->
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
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold border-b pb-2">Mi Cuenta</h3>
                <ul class="space-y-2 mt-4">
                    <li>
                        <a href="<?php echo BASE_URL('/account/profile.php'); ?>" class="block p-2 rounded-md bg-brand-pale text-brand-green font-semibold">
                            Mi Perfil
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL('/account/direcciones.php'); ?>" class="block p-2 rounded-md hover:bg-gray-100">
                            Mis Direcciones
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL('/account/pedidos.php'); ?>" class="block p-2 rounded-md hover:bg-gray-100">
                            Mis Pedidos
                        </a>
                    </li>
                    <li>
                        <a href="/account/logout.php" class="block p-2 rounded-md text-red-600 hover:bg-red-50">
                            Cerrar Sesión
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Columna 2: Contenido (Datos del usuario) -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-semibold mb-6">Mis Datos</h2>
                
                <!-- El formulario ahora envía a profile.php (esta misma pág) -->
                <form action="<?php echo base_url('account/profile.php'); ?>" method="POST">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre</label>
                            <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($user['nombre']); ?>"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-brand-green focus:border-brand-green">
                        </div>
                        <div>
                            <label for="apellido" class="block text-sm font-medium text-gray-700">Apellido</label>
                            <input type="text" name="apellido" id="apellido" value="<?php echo htmlspecialchars($user['apellido']); ?>"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-brand-green focus:border-brand-green">
                        </div>
                        <div class="md:col-span-2">
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100" readonly>
                            <p class="text-xs text-gray-500 mt-1">El email no se puede cambiar.</p>
                        </div>
                         <div>
                            <label for="telefono" class="block text-sm font-medium text-gray-700">Teléfono</label>
                            <input type="text" name="telefono" id="telefono" value="<?php echo htmlspecialchars($user['telefono'] ?? ''); ?>"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-brand-green focus:border-brand-green">
                        </div>
                    </div>
                    
                    <div class="mt-8 text-right">
                        <button type="submit" class="bg-brand-green text-white px-6 py-2 rounded-full font-semibold hover:bg-opacity-90 transition-all">
                            Guardar Cambios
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