<?php
// account/login.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

// Si ya está logueado, ir a perfil
if (isset($_SESSION['user_id'])) {
    header('Location: ' . base_url('account/profile.php'));
    exit();
}

$error = '';
$email = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = 'Por favor, complete todos los campos.';
    } else {
        try {
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nombre'] = $user['nombre'];
                $_SESSION['user_rol'] = $user['rol'];

                header('Location: ' . base_url('account/profile.php'));
                exit();
            } else {
                $error = 'Email o contraseña incorrectos.';
            }

        } catch (PDOException $e) {
            $error = 'Error de base de datos: ' . $e->getMessage();
        }
    }
}

$page_title = 'Iniciar Sesión - Puppy Confort';
require_once __DIR__ . '/../includes/header.php';

?>

<div class="flex items-center justify-center min-h-[calc(100vh-200px)] bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
  <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-lg">
    <div class="text-center">
      <h2 class="text-3xl font-bold text-gray-900">Inicia sesión en tu cuenta</h2>
      <p class="mt-2 text-sm text-gray-600">
        ¿No tienes cuenta?
        <a href="<?php echo base_url('account/register.php'); ?>" class="text-brand-green font-medium hover:underline">Regístrate</a>
      </p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" role="alert">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <form class="mt-8 space-y-6" action="<?php echo base_url('account/login.php'); ?>" method="POST">
      <div class="rounded-md shadow-sm -space-y-px">
        <div>
          <label for="email" class="sr-only">Email</label>
          <input id="email" name="email" type="email" autocomplete="email" required
                 class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-brand-green focus:border-brand-green sm:text-sm"
                 placeholder="Email" value="<?php echo htmlspecialchars($email); ?>">
        </div>
        <div>
          <label for="password" class="sr-only">Contraseña</label>
          <input id="password" name="password" type="password" required
                 class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-brand-green focus:border-brand-green sm:text-sm"
                 placeholder="Contraseña">
        </div>
      </div>

      <div class="flex items-center justify-between">
        <div class="text-sm">
          <a href="<?php echo base_url('pages/faq.php'); ?>" class="font-medium text-brand-green hover:underline">¿Olvidaste tu contraseña?</a>
        </div>
      </div>

      <div>
        <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-full text-white bg-brand-green hover:bg-opacity-90">
          Iniciar Sesión
        </button>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
