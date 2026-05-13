<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/usuario.php';

class BeneficiarioController {
    private $db;
    private $usuarioModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conectar();
        $this->usuarioModel = new Usuario($this->db);
    }

    public function index() {
        return $this->usuarioModel->listarBeneficiarios();
    }
}

// Para manejo de peticiones directas si es necesario (como en usuarioController.php)
if (basename($_SERVER['PHP_SELF']) == 'BeneficiarioController.php') {
    $controller = new BeneficiarioController();
    // Aquí se podrían manejar acciones POST/GET si las hubiera
}
?>
