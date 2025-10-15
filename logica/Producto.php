<?php
require_once(__DIR__ . "/../persistencia/Conexion.php");
require_once(__DIR__ . "/../persistencia/ProductoDAO.php");
class Producto {
     private $idProducto;
    private $nombre;
    private $tamaño;    
    private $precioVenta;
    private $imagen;
    private $proveedorId; 
    private $tipoProductoId; 

    public function __construct(
        $idProducto = 0, 
        $nombre = "", 
        $tamaño = "", 
        $precioVenta = 0.0, 
        $imagen = "", 
        $proveedorId = 0, 
        $tipoProductoId = 0 
    ){
        $this->idProducto = $idProducto;
        $this->nombre = $nombre;
        $this->tamaño = $tamaño;
        $this->precioVenta = $precioVenta;
        $this->imagen = $imagen;
        $this->proveedorId = $proveedorId;
        $this->tipoProductoId = $tipoProductoId;
    }

    public function getIdProducto(){ return $this->idProducto; }
    public function getNombre(){ return $this->nombre; }
    public function getTamano(){ return $this->tamaño; } 
    public function getPrecioVenta(){ return $this->precioVenta; }
    public function getImagen(){ return $this->imagen; }
    public function getProveedorId(){ return $this->proveedorId; }
    public function getTipoProductoId(){ return $this->tipoProductoId; }

    public function setIdProducto($idProducto){ $this->idProducto = $idProducto; }
    public function setNombre($nombre){ $this->nombre = $nombre; }
    public function setTamano($tamaño){ $this->tamaño = $tamaño; }
    public function setPrecioVenta($precioVenta){ $this->precioVenta = $precioVenta; }
    public function setImagen($imagen){ $this->imagen = $imagen; }
    public function setProveedorId($proveedorId){ $this->proveedorId = $proveedorId; }
    public function setTipoProductoId($tipoProductoId){ $this->tipoProductoId = $tipoProductoId; }
    
    
    public function registrar(){
        $conexion = new Conexion();
        $conexion->abrir();
        
        $productoDAO = new ProductoDAO(
            0, 
            $this->nombre,
            $this->tamaño,
            $this->precioVenta,
            $this->imagen,
            $this->proveedorId,
            $this->tipoProductoId
        );
        
        $conexion->ejecutar($productoDAO->registrar());
        $conexion->cerrar();
    }   

    public function consultarTodos(){
    $conexion = new Conexion();
    $productoDAO = new ProductoDAO();
    $conexion->abrir();
    $conexion->ejecutar($productoDAO->consultarTodos());
    
    $productos = array();
        while (($datos = $conexion->registro()) != null) {
            $producto = new Producto(
                $datos[0], 
                $datos[1], 
                $datos[2], 
                $datos[3], 
                $datos[4], 
                $datos[5], 
                $datos[6]  
            );
            array_push($productos, $producto);
        }
        $conexion->cerrar();
        return $productos;
    }
}
?>