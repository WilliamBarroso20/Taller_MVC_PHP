<?php
require_once '../app/models/ProductoModel.php';

class ProductoController {
    public function index() {
        // Si se envió el formulario (POST)
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            ProductoModel::guardarProducto($_POST['nombre'], $_POST['categoria'], $_POST['precio'], $_POST['stock']);
            header("Location: index.php?ejercicio=1"); // Recargar para evitar reenvío
            exit();
        }
        
        // Obtener datos y cargar vista
        $productos = ProductoModel::obtenerProductos();
        require_once '../app/views/producto_view.php';
    }
}
?>