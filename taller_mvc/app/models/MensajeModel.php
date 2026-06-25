<?php
require_once '../app/config/conexion.php';
class MensajeModel {
    public static function obtenerMensajes() {
        $db = Conexion::conectar();
        return $db->query("SELECT * FROM mensajes")->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function guardarMensaje($nombre, $correo, $asunto, $mensaje) {
        $db = Conexion::conectar();
        $stmt = $db->prepare("INSERT INTO mensajes (nombre, correo, asunto, mensaje) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $correo, $asunto, $mensaje]);
    }
}