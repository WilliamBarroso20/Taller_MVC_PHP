<?php
// Obtenemos qué ejercicio pidió el usuario
$ejercicio = isset($_GET['ejercicio']) ? $_GET['ejercicio'] : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Taller MVC - William Barroso</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; }
        .menu { display: flex; gap: 15px; margin-bottom: 30px; }
        .menu a { padding: 10px 20px; background: #0056b3; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .contenedor { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        input, button { margin: 5px 0; padding: 8px; }
    </style>
</head>
<body>
    <h1>Taller Práctico MVC</h1>
    <div class="menu">
        <a href="index.php?ejercicio=1">Ejercicio 1 (Inventario)</a>
        <a href="index.php?ejercicio=2">Ejercicio 2 (Contacto)</a>
        <a href="index.php?ejercicio=3">Ejercicio 3 (Catálogo)</a>
    </div>

    <div class="contenedor">
        <?php
        if ($ejercicio == 1) {
            // Cargar controlador del ejercicio 1
            require_once '../app/controllers/ProductoController.php';
            $controller = new ProductoController();
            $controller->index();
        } elseif ($ejercicio == 2) {
            require_once '../app/controllers/MensajeController.php';
            $controller = new MensajeController();
            $controller->index();
        } elseif ($ejercicio == 3) {
            require_once '../app/controllers/AsignaturaController.php';
            $controller = new AsignaturaController();
            $controller->index();
        }
        ?>
    </div>
</body>
</html>