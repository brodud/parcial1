<?php 
require_once ("logica/Producto.php");
require_once ("logica/Proveedor.php");
require_once ("persistencia/tipoProductoDAO.php");
require_once ("persistencia/Conexion.php");


// Manejar el registro de productos
if (isset($_POST["registrar"])) {
    $nombre = $_POST['nombre'];
    $tamaño = $_POST['tamaño'];
    $precio = $_POST['precioVenta'];
    $imagen = ""; 
    $idProveedor = $_POST['proveedorId'];
    $idTipo = $_POST['tipoProductoId'];
    
    // Crear producto
    $producto = new Producto(0, $nombre, $tamaño, $precio, "", $idProveedor, $idTipo);
    
    try {
        $producto->registrar();
        $mensajeExito = "Producto almacenado exitosamente.";
    } catch (Exception $e) {
        $mensajeError = "Error al registrar producto: " . $e->getMessage();
    }
}
//cargar tipoproducto
    $tipoProductoDAO = new TipoProductoDAO();
    try {
        $tipos = $tipoProductoDAO->listar();
    } catch (Exception $e) {
        $tipos = [];
        $mensajeErrorTipos = "Error al cargar tipos de producto: " . $e->getMessage();
    }
//cargar proveedor
    $proveedor = new Proveedor();
    try {
        $proveedores = $proveedor->consultarTodos();
    } catch (Exception $e) {
        $proveedores = [];
        $mensajeErrorProveedores = "Error al cargar proveedores: " . $e->getMessage();
    }
?> 

<!DOCTYPE html>
<html lang="en">    
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Registrar Producto</title>
</head>
<body>
    <div class="container">
        <div class="row mt-5 justify-content-center">
            <div class="col-lg-8 col-md-10"> 
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        <h3>Registrar producto</h3>
                    </div>
                    <div class="card-body">
                        <?php 
                        // Mensajes de éxito o error
                        if(isset($mensajeExito)){
                            echo "<div class='alert alert-success' role='alert'>$mensajeExito</div>";
                        }
                        if(isset($mensajeError)){
                            echo "<div class='alert alert-danger' role='alert'>$mensajeError</div>";
                        }
                        ?>
                        
                        <form method="post" action="registrarProducto.php" enctype="multipart/form-data">
                            
                            <div class="mb-3">
                                <label for="inputNombre" class="form-label">Nombre:</label>
                                <input type="text" class="form-control" id="inputNombre" name="nombre" required>
                            </div>

                            <div class="mb-3">
                                <label for="inputTamano" class="form-label">Tamaño (en mL):</label>
                                <input type="text" class="form-control" id="inputTamano" name="tamaño" required>
                            </div>

                            <div class="mb-3">
                                <label for="inputPrecio" class="form-label">Precio Venta:</label>
                                <input type="number" step="0.01" class="form-control" id="inputPrecio" name="precioVenta" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="inputImagen" class="form-label">Imagen:</label>
                                <input type="file" class="form-control" id="inputImagen" name="imagen">
                            </div>

                            <div class="mb-3">
                                <label for="selectProveedor" class="form-label">Proveedor:</label>
                                <select class="form-select" id="selectProveedor" name="proveedorId" required>
                                    <?php foreach($proveedores as $prov): ?>
                                        <option value="<?php echo $prov->getIdProveedor(); ?>" <?php echo (isset($idProveedor) && $idProveedor == $prov->getIdProveedor()) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($prov->getNombre()); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>                                
                            </div>
                            
                            <div class="mb-3">
                                <label for="selectTipo" class="form-label">Tipo de Producto:</label>
                                <select class="form-select" id="selectTipo" name="tipoProductoId" required>
                                    <option value="" selected disabled>Selecciona el tipo</option>
                                    <?php foreach($tipos as $tipo): ?>
                                        <option value="<?php echo $tipo['id']; ?>">
                                            <?php echo $tipo['nombre']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="d-grid gap-2 mt-2">
                                <div class="d-grid gap-2 mt-2">
                                <button type="submit" class="btn btn-success" name="registrar">Registrar Producto</button>
                                <a href="consultarProducto.php" class="btn btn-primary">Consultar Todos los Productos</a>
                            </div>
                            
                        </form>


                </div>
            </div>
        </div>
    </div>
</body>
</html>
