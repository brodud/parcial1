<?php
require_once("logica/Producto.php");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-dark text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="mb-0">Lista de Productos</h3>
                            <a href="registrarProducto.php" class="btn btn-light">
                                Nuevo Producto
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            // 1. Crear una instancia de Producto
                            $producto = new Producto();
                            // 2. Ejecutar la consulta para obtener el array de objetos Producto
                            $productos = $producto->consultarTodos();
                            
                            if (!empty($productos)) {
                        ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Tamaño</th>
                                        <th>Precio Venta</th>
                                        <th>Imagen</th>
                                        <th>Proveedor ID</th>
                                        <th>Tipo ID</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($productos as $prod): ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo $prod->getIdProducto(); ?></td>
                                        <td><?php echo htmlspecialchars($prod->getNombre()); ?></td>
                                        <td><?php echo htmlspecialchars($prod->getTamano()); ?> mL</td>
                                        <td class="text-success fw-bold">$<?php echo number_format($prod->getPrecioVenta(), 2); ?></td>
                                        <td>
                                            <?php if(!empty($prod->getImagen())): ?>
                                                <img src="<?php echo $prod->getImagen(); ?>" alt="Imagen" style="max-width: 50px; max-height: 50px;">
                                            <?php else: ?>
                                                <span class="text-muted">Sin imagen</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $prod->getProveedorId(); ?></td>
                                        <td><?php echo $prod->getTipoProductoId(); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <div class="alert alert-info mt-3">
                                Total de productos: <strong><?php echo count($productos); ?></strong>
                            </div>
                        </div>
                        <?php
                            } else {
                                echo '
                                <div class="text-center py-5">
                                    <h4 class="text-muted">No hay productos registrados</h4>
                                    <p class="text-muted">No se han encontrado productos en la base de datos.</p>
                                    <a href="registrarProducto.php" class="btn btn-primary mt-3">
                                        Registrar Primer Producto
                                    </a>
                                </div>';
                            }
                        } catch (Exception $e) {
                            echo '<div class="alert alert-danger" role="alert">
                                    <strong>Error de Conexión o Consulta:</strong> ' . $e->getMessage() . '
                                  </div>';
                        }
                        ?>
                    </div>
                    <div class="card-footer text-muted">
                        <div class="row">
                            <div class="col-md-6">
                                <small>Sistema de Gestión de Productos</small>
                            </div>
                            <div class="col-md-6 text-end">
                                <small>Actualizado: <?php echo date('d/m/Y H:i:s'); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>