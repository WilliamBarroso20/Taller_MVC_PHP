<?php
require_once '../app/models/AsignaturaModel.php';
class AsignaturaController {
    public function index() {
        $busqueda = isset($_GET['buscar']) ? $_GET['buscar'] : '';
        $asignaturas = AsignaturaModel::listar($busqueda);
        require_once '../app/views/asignatura_view.php';
    }
}