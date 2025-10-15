<?php
require_once(__DIR__ . "/../persistencia/Conexion.php");
require_once(__DIR__ . "/../persistencia/ProveedorDAO.php");
class Proveedor{
    private $idProveedor;
    private $nombre;
    
    public function __construct($idProveedor = 0, $nombre = ""){
        $this->idProveedor = $idProveedor;
        $this->nombre = $nombre;
    }

    public function getIdProveedor(){
        return $this->idProveedor;
    }

    public function getNombre(){
        return $this->nombre;
    }
    
    public function setIdProveedor($idProveedor){
        $this->idProveedor = $idProveedor;
    }

    public function setNombre($nombre){
        $this->nombre = $nombre;
    }
    public function registrar(){
        $conexion = new Conexion();
        $conexion->abrir();
        
        $proveedorDAO = new ProveedorDAO(0, $this->nombre);
        
        $conexion->ejecutar($proveedorDAO->registrar());
        $conexion->cerrar();
    }

    // consultar todos los proveedores
    public function consultarTodos(){
        $conexion = new Conexion();
        $proveedorDAO = new ProveedorDAO();
        $conexion->abrir();
        $conexion->ejecutar($proveedorDAO->consultarTodos()); 
        
        $proveedores = array();
        while (($datos = $conexion->registro()) != null) {
            $proveedor = new Proveedor(
                $datos[0], 
                $datos[1]
            );
            array_push($proveedores, $proveedor);
        }
        $conexion->cerrar();
        return $proveedores;
    }
}
?>