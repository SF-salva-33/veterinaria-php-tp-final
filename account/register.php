<?php
// account/register.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . base_url('account/profile.php'));
    exit();
}

$error = '';
$nombre = '';
$apellido = '';
$email = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($nombre) || empty($apellido) || empty($email) || empty($password)) {
        $error = 'Todos los campos son obligatorios.';
    } elseif ($password !== $password_confirm) {
        $error = 'Las contraseñas no coinciden.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El formato del email no es válido.';
    } else {
        try {
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Este email ya está registrado. 
                          <a href="' . base_url('account/login.php') . '" class="font-bold underline">
                          Inicia sesión</a>.';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $db->prepare(
                    "INSERT INTO users (nombre, apellido, email, password, rol)
                     VALUES (?, ?, ?, ?, 'cliente')"
                );
                $stmt->execute([$nombre, $apellido, $email, $hashed_password]);

                $_SESSION['user_id'] = $db->lastInsertId();
                $_SESSION['user_nombre'] = $nombre;
                $_SESSION['user_rol'] = 'cliente';

                header('Location: ' . base_url('account/profile.php'));
                exit();
            }
        } catch (PDOException $e) {
            $error = 'Error de base de datos: ' . $e->getMessage();
        }
    }
}

$page_title = 'Registro - Puppy Confort';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="flex items-center justify-center min-h-[calc(100vh-200px)] bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
  <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-lg">
    <div class="text-center">
      <h2 class="text-3xl font-bold text-gray-900">Crear una cuenta</h2>
      <p class="mt-2 text-sm text-gray-600">
        ¿Ya tenés una cuenta?
        <a href="<?php echo base_url('account/login.php'); ?>" class="text-brand-green hover:underline">Inicia sesión</a>
      </p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        <?php echo $error; ?>
      </div>
    <?php endif; ?>

    <form class="mt-8 space-y-6" action="<?php echo base_url('account/register.php'); ?>" method="POST">

      <div>
        <label class="font-medium">Nombre</label>
        <input type="text" name="nombre" required class="w-full border p-2 rounded"
               value="<?php echo htmlspecialchars($nombre); ?>">
      </div>

      <div>
        <label class="font-medium">Apellido</label>
        <input type="text" name="apellido" required class="w-full border p-2 rounded"
               value="<?php echo htmlspecialchars($apellido); ?>">
      </div>

      <div>
        <label class="font-medium">Email</label>
        <input type="email" name="email" required class="w-full border p-2 rounded"
               value="<?php echo htmlspecialchars($email); ?>">
      </div>

      <div>
        <label class="font-medium">Contraseña</label>
        <input type="password" name="password" required class="w-full border p-2 rounded">
      </div>

      <div>
        <label class="font-medium">Confirmar contraseña</label>
        <input type="password" name="password_confirm" required class="w-full border p-2 rounded">
      </div>

      <button type="submit"
              class="w-full py-2 bg-brand-green text-white rounded-full font-bold hover:bg-opacity-90">
        Registrarse
      </button>

    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
