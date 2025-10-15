<?php 
require_once ("../logica/TipoProducto.php"); 
require_once ("../logica/Proveedor.php");
require_once ("../persistencia/Conexion.php");

$mensajeExitoTipo = $mensajeErrorTipo = "";
$mensajeExitoProveedor = $mensajeErrorProveedor = "";

// registrar TIPO DE PRODUCTO
if (isset($_POST["registrarTipo"])) {
    $nombreTipo = $_POST['nombreTipo'];
    
    $tipoProducto = new TipoProducto(0, $nombreTipo);
    
    try {
        $tipoProducto->registrar();
        $mensajeExitoTipo = "Tipo de Producto almacenado exitosamente.";
    } catch (Exception $e) {
        $mensajeErrorTipo = "Error al registrar Tipo de Producto: " . $e->getMessage();
    }
}

// registrar PROVEEDOR
if (isset($_POST["registrarProveedor"])) {
    $nombreProveedor = $_POST['nombreProveedor'];
    
    $proveedor = new Proveedor(0, $nombreProveedor);
    
    try {
        $proveedor->registrar();
        $mensajeExitoProveedor = "Proveedor almacenado exitosamente.";
    } catch (Exception $e) {
        $mensajeErrorProveedor = "Error al registrar Proveedor: " . $e->getMessage();
    }
}

?> 


<!DOCTYPE html>
<html lang="en">    
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Gestión de Catálogos</title>
</head>
<body>
    <div class="container">
        <h2 class="mt-4 mb-4 text-center">Gestión de Tipos y Proveedores</h2>

        <div class="row">
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0">Registrar Nuevo Tipo de Producto</h4>
                    </div>
                    <div class="card-body">
                        <?php 
                        if(!empty($mensajeExitoTipo)){
                            echo "<div class='alert alert-success' role='alert'>$mensajeExitoTipo</div>";
                        }
                        if(!empty($mensajeErrorTipo)){
                            echo "<div class='alert alert-danger' role='alert'>$mensajeErrorTipo</div>";
                        }
                        ?>
                        <form method="post" action="gestionCatalogos.php">
                            <div class="mb-3">
                                <label for="inputNombreTipo" class="form-label">Nombre del Tipo:</label>
                                <input type="text" class="form-control" id="inputNombreTipo" name="nombreTipo" required>
                            </div>
                            <button type="submit" class="btn btn-info text-white" name="registrarTipo">
                                <i class="fas fa-plus me-2"></i> Registrar Tipo
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h4 class="mb-0">Registrar Nuevo Proveedor</h4>
                    </div>
                    <div class="card-body">
                        <?php 
                        if(!empty($mensajeExitoProveedor)){
                            echo "<div class='alert alert-success' role='alert'>$mensajeExitoProveedor</div>";
                        }
                        if(!empty($mensajeErrorProveedor)){
                            echo "<div class='alert alert-danger' role='alert'>$mensajeErrorProveedor</div>";
                        }
                        ?>
                        <form method="post" action="gestionCatalogos.php">
                            <div class="mb-3">
                                <label for="inputNombreProveedor" class="form-label">Nombre del Proveedor:</label>
                                <input type="text" class="form-control" id="inputNombreProveedor" name="nombreProveedor" required>
                            </div>
                            <button type="submit" class="btn btn-secondary" name="registrarProveedor">
                                <i class="fas fa-plus me-2"></i> Registrar Proveedor
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-3">
             <a href="index.php" class="btn btn-outline-primary">
                <i class="fas fa-home me-2"></i> Volver a Inicio
            </a>
            <a href="consultarCatalogos.php" class="btn btn-outline-success">
                <i class="fas fa-eye me-2"></i> Ver Catálogos
            </a>
        </div>
        
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>