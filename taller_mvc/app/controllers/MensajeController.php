<?php
require_once '../app/models/MensajeModel.php';
class MensajeController {
    public function index() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            MensajeModel::guardarMensaje($_POST['nombre'], $_POST['correo'], $_POST['asunto'], $_POST['mensaje']);
            header("Location: index.php?ejercicio=2"); exit();
        }
        $mensajes = MensajeModel::obtenerMensajes();
        require_once '../app/views/mensaje_view.php';
    }
}