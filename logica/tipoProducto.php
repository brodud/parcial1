<?php
require_once(__DIR__ . "/../persistencia/Conexion.php"); 
require_once(__DIR__ . "/../persistencia/tipoProductoDAO.php");
class TipoProducto{
    private $idTipoProducto;
    private $nombre;

    public function __construct($idTipoProducto, $nombre){
        $this->idTipoProducto = $idTipoProducto;
        $this->nombre = $nombre;
    }

    public function getIdTipoProducto(){
        return $this->idTipoProducto;
    }

    public function getNombre(){
        return $this->nombre;
    }
    public function setIdTipoProducto($idTipoProducto){
        $this->idTipoProducto = $idTipoProducto;
    }

    public function setNombre($nombre){
        $this->nombre = $nombre;
    }
    
    public function registrar(){
        $conexion = new Conexion();
        $conexion->abrir();
        
        $tipoProductoDAO = new TipoProductoDAO(0, $this->nombre);
        
        $conexion->ejecutar($tipoProductoDAO->registrar());
        $conexion->cerrar();
    }
    public function consultarTodos(){
        $conexion = new Conexion();
        $tipoProductoDAO = new TipoProductoDAO();
        $conexion->abrir();
        $conexion->ejecutar($tipoProductoDAO->consultarTodos()); 
        
        $tipos = array();
        while (($datos = $conexion->registro()) != null) {
            $tipo = new TipoProducto(
                $datos[0], 
                $datos[1]
            );
            array_push($tipos, $tipo);
        }
        $conexion->cerrar();
        return $tipos;   
     }       
   
}