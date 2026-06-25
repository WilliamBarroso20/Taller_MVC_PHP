<?php
require_once '../app/config/conexion.php';
class AsignaturaModel {
    public static function listar($busqueda = '') {
        $db = Conexion::conectar();
        if ($busqueda) {
            $stmt = $db->prepare("SELECT * FROM asignaturas WHERE nombre_asignatura LIKE ?");
            $stmt->execute(["%$busqueda%"]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return $db->query("SELECT * FROM asignaturas")->fetchAll(PDO::FETCH_ASSOC);
    }
}