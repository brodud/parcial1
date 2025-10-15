<?php

class ProductoDAO {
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
    //sentencia SQL para insertar un nuevo producto.
    
    public function registrar(){
    return "insert into Producto (nombre, tamaño, precioVenta, imagen, Proveedor_idProveedor, TipoProducto_idTipoProducto)
            values ('" . $this->nombre . "', 
                    '" . $this->tamaño . "', 
                    " . $this->precioVenta . ", 
                    '" . $this->imagen . "', 
                    " . $this->proveedorId . ", 
                    " . $this->tipoProductoId . ")";
}
    
public function consultarTodos(){
    return "SELECT idProducto, nombre, tamaño, precioVenta, imagen, Proveedor_idProveedor, TipoProducto_idTipoProducto 
            FROM Producto 
            ORDER BY nombre";
}

}
?>