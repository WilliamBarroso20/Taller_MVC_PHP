<?php
class Conexion {
    public static function conectar() {
        $host = 'localhost';
        $db = 'taller_mvc';
        $user = 'root';
        $pass = ''; // XAMPP por defecto no tiene contraseña

        try {
            // Usamos PDO que es más seguro y estándar para MVC
            $conexion = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conexion;
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }
}
?>