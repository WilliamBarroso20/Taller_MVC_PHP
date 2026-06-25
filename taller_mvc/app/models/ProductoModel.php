<?php
require_once '../app/config/conexion.php';

class ProductoModel {
    public static function obtenerProductos() {
        $db = Conexion::conectar();
        $stmt = $db->query("SELECT * FROM productos");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function guardarProducto($nombre, $categoria, $precio, $stock) {
        $db = Conexion::conectar();
        $stmt = $db->prepare("INSERT INTO productos (nombre, categoria, precio, stock) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $categoria, $precio, $stock]);
    }
}
?>