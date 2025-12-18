<?php
// includes/header.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// NOTA: config/db.php debe haberse incluido antes en cada página
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Puppy Confort'; ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<style>
/* ... tus estilos ... */
</style>
</head>
<body class="bg-white text-gray-800">
<header class="sticky top-0 bg-white shadow-sm z-50">
    <nav class="container mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
        <a href="<?php echo BASE_URL('index.php'); ?>" class="text-2xl font-bold text-gray-900">Puppy Confort</a>

        <div class="hidden md:flex items-center space-x-6">
            
            <a href="<?php echo BASE_URL('/pages/clinica.php'); ?>" class="text-gray-600 hover:text-brand-green">Veterinaria</a>
            <a href="<?php echo BASE_URL('/pages/tienda.php'); ?>" class="text-gray-600 hover:text-brand-green">Tienda</a>
            <a href="<?php echo BASE_URL('/pages/peluqueria.php'); ?>" class="text-gray-600 hover:text-brand-green">Peluquería</a>
        </div>

        <div class="flex items-center space-x-4">
            <a href="<?php echo BASE_URL('/pages/carrito.php'); ?>" class="text-gray-600 hover:text-brand-green" title="Ver carrito">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
            </a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?php echo BASE_URL('/account/profile.php'); ?>" class="hidden sm:inline-block text-sm text-gray-600 hover:text-brand-green" title="Mi Perfil">
                    <i data-lucide="user" class="w-5 h-5"></i>
                </a>
                <a href="<?php echo base_url('/account/logout.php'); ?>" class="text-sm bg-gray-200 text-gray-800 px-4 py-2 rounded-full font-medium">Salir</a>
            <?php else: ?>
                <a href="<?php echo base_url('/account/login.php'); ?>" class="hidden sm:inline-block text-sm text-gray-600 hover:text-brand-green">Iniciar Sesión</a>
                <a href="<?php echo base_url('/account/register.php'); ?>" class="text-sm bg-brand-green text-white px-4 py-2 rounded-full font-medium">Registrarse</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
<main>
