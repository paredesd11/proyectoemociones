<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Estudiante.php';

class UsuarioController {
    private $db;
    private $usuarioModel;
    private $estudianteModel;

    public function __construct($db) {
        $this->db = $db;
        $this->usuarioModel = new Usuario($db);
        $this->estudianteModel = new Estudiante($db);
    }

    // Muestra el perfil del usuario (Redirecciona a la vista o carga datos)
    public function perfil() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: ../public/login.php");
            exit();
        }

        // Aquí podrías cargar datos para una vista 'profile.php' si la crearas
        // Por ahora, redirigimos al dashboard donde se ven los datos básicos
        header("Location: ../public/dashboard.php");
    }

    // Aquí irían métodos futuros como:
    // public function actualizarPassword() { ... }
    // public function actualizarFoto() { ... }
}
?>