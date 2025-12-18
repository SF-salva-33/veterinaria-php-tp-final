<?php
// pages/gestionar_carrito.php
// Este script NO muestra HTML. Solo procesa datos y redirige.

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

// 1. Verificar que el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . base_url('account/login.php'));
    exit();
}

// 2. Verificar que se envió un formulario POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $user_id = $_SESSION['user_id'];
    $producto_id = $_POST['producto_id'] ?? 0;
    $action = $_POST['action'] ?? 'add';
    $cantidad = $_POST['cantidad'] ?? 1;

    // Sanitización básica
    $producto_id = filter_var($producto_id, FILTER_VALIDATE_INT);
    $cantidad = filter_var($cantidad, FILTER_VALIDATE_INT);
    
    if ($producto_id && $cantidad > 0) {
        
        try {
            if ($action == 'add') {
                // 3. Revisar si el producto ya está en el carrito
                $stmt = $db->prepare("SELECT id, cantidad FROM carrito WHERE user_id = ? AND producto_id = ?");
                $stmt->execute([$user_id, $producto_id]);
                $item_existente = $stmt->fetch();

                if ($item_existente) {
                    // 4a. Si existe, ACTUALIZAR (sumar la cantidad)
                    $nueva_cantidad = $item_existente['cantidad'] + $cantidad;
                    $update_stmt = $db->prepare("UPDATE carrito SET cantidad = ? WHERE id = ?");
                    $update_stmt->execute([$nueva_cantidad, $item_existente['id']]);
                } else {
                    // 4b. Si no existe, INSERTAR
                    $insert_stmt = $db->prepare("INSERT INTO carrito (user_id, producto_id, cantidad) VALUES (?, ?, ?)");
                    $insert_stmt->execute([$user_id, $producto_id, $cantidad]);
                }
            }
            
            // 5. REDIRECCIÓN DE ÉXITO (MODIFICADO)
            // Volvemos a la tienda con la señal ?status=agregado
            header("Location: " . base_url('pages/tienda.php?status=agregado'));
            exit();
            
        } catch (PDOException $e) {
            // Si hay error en la DB, volvemos a la tienda con error
            header("Location: " . base_url('pages/tienda.php?error=db'));
            exit();
        }
    }
}

// Si llega aquí sin POST o datos inválidos, volver a la tienda limpio
header("Location: " . base_url('pages/tienda.php'));
exit();