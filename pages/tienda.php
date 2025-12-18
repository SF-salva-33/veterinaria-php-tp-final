<?php
// pages/tienda.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

// LÓGICA DE FILTRADO (Igual que antes)
$filtro_categoria = $_GET['categoria'] ?? '';
$filtro_tipo = $_GET['tipo'] ?? '';

try {
    $sql = "SELECT p.*, c.nombre as nombre_categoria 
            FROM productos p
            JOIN categorias c ON p.categoria_id = c.id
            WHERE p.stock > 0";
    $params = [];
    if (!empty($filtro_categoria)) {
        $sql .= " AND c.nombre = ?";
        $params[] = $filtro_categoria;
    }
    if (!empty($filtro_tipo)) {
        $sql .= " AND p.tipo = ?";
        $params[] = $filtro_tipo;
    }
    $sql .= " ORDER BY p.nombre";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $productos = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_db = "Error: " . $e->getMessage();
    $productos = [];
}
?>

<style>
    #toast-notification {
        visibility: hidden; /* Oculto por defecto */
        min-width: 300px;
        background-color: #333; /* Fondo oscuro */
        color: #fff;
        text-align: center;
        border-radius: 8px;
        padding: 16px;
        position: fixed;
        z-index: 50;
        left: 50%;
        bottom: 30px;
        transform: translateX(-50%);
        box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        font-size: 16px;
        opacity: 0;
        transition: opacity 0.5s, bottom 0.5s;
    }

    #toast-notification.show {
        visibility: visible;
        opacity: 1;
        bottom: 50px; /* Sube un poquito al aparecer */
    }
    
    #toast-notification.success {
        background-color: #10B981; /* Verde Brand */
    }
</style>

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 relative">
    
    <div id="toast-notification">Producto agregado al carrito</div>

    <h1 class="text-4xl font-bold text-center text-gray-900 mb-12">Nuestra Tienda</h1>

    <div class="mb-8 p-4 bg-gray-50 rounded-lg shadow-sm">
        <h3 class="text-lg font-semibold mb-2 text-gray-700">Filtrar por:</h3>
        <form action="<?php echo base_url('pages/tienda.php'); ?>" method="GET" class="flex flex-wrap gap-4">
            <select name="categoria" onchange="this.form.submit()" class="border border-gray-300 rounded-md px-3 py-2">
                <option value="">Categoría (Todos)</option>
                <option value="perro" <?php echo ($filtro_categoria == 'perro') ? 'selected' : ''; ?>>Perro</option>
                <option value="gato" <?php echo ($filtro_categoria == 'gato') ? 'selected' : ''; ?>>Gato</option>
            </select>
            <select name="tipo" onchange="this.form.submit()" class="border border-gray-300 rounded-md px-3 py-2">
                <option value="">Tipo (Todos)</option>
                <option value="alimento" <?php echo ($filtro_tipo == 'alimento') ? 'selected' : ''; ?>>Alimento</option>
                <option value="juguete" <?php echo ($filtro_tipo == 'juguete') ? 'selected' : ''; ?>>Juguete</option>
                <option value="medicina" <?php echo ($filtro_tipo == 'medicina') ? 'selected' : ''; ?>>Medicina</option>
                <option value="cama" <?php echo ($filtro_tipo == 'cama') ? 'selected' : ''; ?>>Camas</option>
                <option value="ropa" <?php echo ($filtro_tipo == 'ropa') ? 'selected' : ''; ?>>Ropa</option>
                <option value="accesorio" <?php echo ($filtro_tipo == 'accesorio') ? 'selected' : ''; ?>>Accesorios</option>
            </select>
            <?php if(!empty($filtro_categoria) || !empty($filtro_tipo)): ?>
                <a href="<?php echo base_url('pages/tienda.php'); ?>" class="text-sm text-red-500 hover:underline self-center">Limpiar filtros</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (empty($productos)): ?>
        <p class="text-center text-gray-600">No se encontraron productos.</p>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach ($productos as $producto): ?>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden text-center p-6 flex flex-col hover:-translate-y-1 transition-transform">
                    <a href="producto_detalle.php?id=<?php echo $producto['id']; ?>" class="flex-grow group">
                        <div class="bg-brand-cream rounded-lg p-4 mb-4">
                            <img src="<?php echo !empty($producto['imagen']) ? htmlspecialchars($producto['imagen']) : 'https://www.paraisodemascotas.com.ar/wp-content/uploads/2021/09/cooperacion.jpg'; ?>" 
                                 alt="<?php echo htmlspecialchars($producto['nombre']); ?>" 
                                 class="w-full h-40 object-contain mix-blend-multiply group-hover:scale-110 transition-transform">
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 group-hover:text-brand-green"><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                        <p class="text-gray-900 font-bold text-xl my-2">$<?php echo number_format($producto['precio'], 2); ?></p>
                    </a>
                    
                    <form action="<?php echo base_url('pages/gestionar_carrito.php'); ?>" method="POST" class="mt-4">
                        <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                        <input type="hidden" name="cantidad" value="1">
                        <input type="hidden" name="action" value="add">
                        <button type="submit" class="w-full bg-gray-100 text-gray-800 font-medium py-2 px-4 rounded-full hover:bg-brand-green hover:text-white transition-all duration-300">
                            Añadir al Carrito
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Obtenemos los parámetros de la URL
        const urlParams = new URLSearchParams(window.location.search);
        
        // Si la URL tiene ?status=agregado
        if (urlParams.get('status') === 'agregado') {
            const toast = document.getElementById("toast-notification");
            
            // Le agregamos clases para mostrarlo y ponerlo verde
            toast.className = "show success";
            toast.innerText = "¡Producto añadido al carrito con éxito!";

            // Después de 3 segundos (3000 ms), quitamos la clase 'show'
            setTimeout(function() { 
                toast.className = toast.className.replace("show", ""); 
            }, 3000);

            // Opcional: Limpiar la URL para que si recargas no vuelva a salir
            // window.history.replaceState({}, document.title, window.location.pathname);
        }
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>