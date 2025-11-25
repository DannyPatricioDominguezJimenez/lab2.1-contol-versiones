<?php
require_once 'db.php';
$pdo = connectDB();

// Lógica READ: Obtener todos los productos
try {
    $stmt = $pdo->query("SELECT * FROM productos ORDER BY id DESC");
    $productos = $stmt->fetchAll();
} catch (\PDOException $e) {
    $productos = [];
    $error_bd = "No se pudieron cargar los productos: " . $e->getMessage();
}

// Lógica para mostrar notificaciones de estado
$message = '';
if (isset($_GET['status'])) {
    $status = $_GET['status'];
    if ($status === 'created') $message = ['type' => 'success', 'text' => '✅ Producto creado exitosamente.'];
    if ($status === 'updated') $message = ['type' => 'info', 'text' => '🔄 Producto actualizado correctamente.'];
    if ($status === 'deleted') $message = ['type' => 'danger', 'text' => '❌ Producto eliminado.'];
    if ($status === 'error') $message = ['type' => 'warning', 'text' => '⚠️ Ocurrió un error: ' . ($_GET['message'] ?? 'Error desconocido')];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD de Productos (Git Practice)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">📦 Gestión de Productos con PHP CRUD</h1>
        
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($message['text']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($error_bd)): ?>
            <div class="alert alert-danger" role="alert"><?php echo $error_bd; ?></div>
        <?php endif; ?>

        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createModal">
            ➕ Agregar Nuevo Producto
        </button>

        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th style="width: 150px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($productos)): ?>
                        <tr><td colspan="5" class="text-center">No hay productos registrados.</td></tr>
                    <?php else: ?>
                        <?php foreach ($productos as $producto): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($producto['id']); ?></td>
                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                            <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                            <td><?php echo htmlspecialchars($producto['stock']); ?></td>
                            <td>
                                <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editModal" 
                                    data-id="<?php echo $producto['id']; ?>" 
                                    data-nombre="<?php echo htmlspecialchars($producto['nombre']); ?>" 
                                    data-precio="<?php echo htmlspecialchars($producto['precio']); ?>" 
                                    data-stock="<?php echo htmlspecialchars($producto['stock']); ?>">
                                    Editar
                                </button>
                                <a href="crud.php?action=delete&id=<?php echo $producto['id']; ?>" 
                                    class="btn btn-sm btn-danger" 
                                    onclick="return confirm('¿Estás seguro de eliminar el producto: <?php echo htmlspecialchars($producto['nombre']); ?>?');">
                                    Eliminar
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="createModalLabel">Crear Nuevo Producto</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="crud.php" method="POST">
            <div class="modal-body">
                <input type="hidden" name="action" value="create">
                <div class="mb-3">
                    <label for="nombre_c" class="form-label">Nombre del Producto</label>
                    <input type="text" class="form-control" id="nombre_c" name="nombre" required>
                </div>
                <div class="mb-3">
                    <label for="precio_c" class="form-label">Precio ($)</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="precio_c" name="precio" required>
                </div>
                <div class="mb-3">
                    <label for="stock_c" class="form-label">Stock (Cantidad)</label>
                    <input type="number" min="0" class="form-control" id="stock_c" name="stock" required>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary">Guardar Producto</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-warning text-dark">
            <h5 class="modal-title" id="editModalLabel">Editar Producto</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="crud.php" method="POST">
            <div class="modal-body">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit-id"> <div class="mb-3">
                    <label for="edit-nombre" class="form-label">Nombre del Producto</label>
                    <input type="text" class="form-control" name="nombre" id="edit-nombre" required>
                </div>
                <div class="mb-3">
                    <label for="edit-precio" class="form-label">Precio ($)</label>
                    <input type="number" step="0.01" min="0" class="form-control" name="precio" id="edit-precio" required>
                </div>
                <div class="mb-3">
                    <label for="edit-stock" class="form-label">Stock (Cantidad)</label>
                    <input type="number" min="0" class="form-control" name="stock" id="edit-stock" required>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-warning">Actualizar Producto</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // CÓDIGO JAVASCRIPT para llenar el modal de EDICIÓN con los datos de la fila, para que asi no haya que recargar la página
        var editModal = document.getElementById('editModal')
        editModal.addEventListener('show.bs.modal', function (event) {
          // Botón que disparó el modal del CRUD
          var button = event.relatedTarget
          // Extraer la información de los atributos data-*
          var id = button.getAttribute('data-id')
          var nombre = button.getAttribute('data-nombre')
          var precio = button.getAttribute('data-precio')
          var stock = button.getAttribute('data-stock')

          // Referenciar los campos del formulario dentro del modal
          var modalIdInput = editModal.querySelector('#edit-id')
          var modalNombreInput = editModal.querySelector('#edit-nombre')
          var modalPrecioInput = editModal.querySelector('#edit-precio')
          var modalStockInput = editModal.querySelector('#edit-stock')

          // Llenar los campos con los datos extraídos
          modalIdInput.value = id
          modalNombreInput.value = nombre
          modalPrecioInput.value = precio
          modalStockInput.value = stock
        })
    </script>
</body>
</html>