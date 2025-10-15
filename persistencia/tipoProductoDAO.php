<?php
class TipoProductoDAO {
    private $idTipoProducto;
    private $nombre;

    public function __construct($idTipoProducto = 0, $nombre = "") {
        $this->idTipoProducto = $idTipoProducto;
        $this->nombre = $nombre;
    }

    // devuelve la sentencia SQL para consultar todos los tipos
    public function consultarTodos() {
        return "SELECT idTipoProducto, nombre FROM TipoProducto ORDER BY nombre";
    }
    public function registrar() {
        return "INSERT INTO TipoProducto (nombre) 
                VALUES ('" . $this->nombre . "')";
    }

    public function listar() {
        $conexion = new Conexion();
        $tipos = [];
        try {
            $conexion->abrir();
            $resultado = "SELECT idTipoProducto, nombre FROM TipoProducto ORDER BY nombre";
            $conexion->ejecutar($resultado);

            while (($tupla = $conexion->registro()) != null) {
                $tipos[] = [
                    'id' => $tupla[0],
                    'nombre' => $tupla[1]
                ];
            }
            $conexion->cerrar();   
        } catch (Exception $e) {            
            throw new Exception("Error al cargar tipos: " . $e->getMessage());
        }

        return $tipos;
    }
}
?>
