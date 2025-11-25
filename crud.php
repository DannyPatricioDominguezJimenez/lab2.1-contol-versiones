<?php
require_once 'db.php';
$pdo = connectDB();

// Función auxiliar para obtener datos de forma segura
function getPostData(array $keys) {
    $data = [];
    foreach ($keys as $key) {
        if (!isset($_POST[$key]) || ($_POST[$key] === '' && $key !== 'id')) {
            return null; // Retorna null si falta alguna clave o está vacía (excepto 'id' en Update)
        }
        $data[$key] = $_POST[$key];
    }
    return $data;
}

// =======================================================
// --- Lógica CREATE (Crear Producto) ---
// =======================================================
if (isset($_POST['action']) && $_POST['action'] === 'create') {
    $data = getPostData(['nombre', 'precio', 'stock']);

    if (!$data) {
        header('Location: index.php?status=error&message=Datos_incompletos_para_crear');
        exit();
    }
    
    // Convertir precio y stock a tipos numéricos
    $nombre = $data['nombre'];
    $precio = (float)$data['precio'];
    $stock = (int)$data['stock'];

    try {
        $sql = "INSERT INTO productos (nombre, precio, stock) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $precio, $stock]);

        header('Location: index.php?status=created');
        exit();
    } catch (\PDOException $e) {
        header('Location: index.php?status=error&message=Error_BD_Crear');
        // Opcional: Para debugging, puedes usar die("Error: " . $e->getMessage());
        exit();
    }
}


// =======================================================
// --- Lógica UPDATE (Actualizar Producto) ---
// =======================================================
if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $data = getPostData(['id', 'nombre', 'precio', 'stock']); // 'id' es requerido ahora

    if (!$data) {
        header('Location: index.php?status=error&message=Datos_incompletos_para_actualizar');
        exit();
    }

    $id = (int)$data['id'];
    $nombre = $data['nombre'];
    $precio = (float)$data['precio'];
    $stock = (int)$data['stock'];
    
    try {
        $sql = "UPDATE productos SET nombre = ?, precio = ?, stock = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $precio, $stock, $id]);

        header('Location: index.php?status=updated');
        exit();
    } catch (\PDOException $e) {
        header('Location: index.php?status=error&message=Error_BD_Actualizar');
        exit();
    }
}


// =======================================================
// --- Lógica DELETE (Eliminar Producto) ---
// =======================================================
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id']) && is_numeric($_GET['id'])) {
    
    $id = (int)$_GET['id'];
    
    try {
        $sql = "DELETE FROM productos WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        header('Location: index.php?status=deleted');
        exit();
    } catch (\PDOException $e) {
        header('Location: index.php?status=error&message=Error_BD_Eliminar');
        exit();
    }
}

// Si se accede a crud.php sin una acción válida, redirigir
header('Location: index.php');
exit();