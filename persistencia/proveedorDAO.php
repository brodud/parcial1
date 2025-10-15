<?php
class ProveedorDAO {
    private $idProveedor;
    private $nombre;
    
    public function __construct($idProveedor = 0, $nombre = "") {
        $this->idProveedor = $idProveedor;
        $this->nombre = $nombre;
    }
    public function registrar() {
        return "INSERT INTO Proveedor (nombre) 
                VALUES ('" . $this->nombre . "')";
    }

    public function consultarTodos() {
        return "SELECT idProveedor, nombre FROM Proveedor ORDER BY nombre";
    }
}
?>