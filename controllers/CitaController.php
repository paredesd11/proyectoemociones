<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Cita.php';
require_once __DIR__ . '/../models/Estudiante.php'; // Necesario para saber el psicólogo asignado

class CitaController {
    private $db;
    private $citaModel;
    private $estudianteModel;

    public function __construct($db) {
        $this->db = $db;
        $this->citaModel = new Cita($db);
        $this->estudianteModel = new Estudiante($db);
    }

    // Procesa la reserva de una nueva cita
    public function reservar() {
        if (!isset($_SESSION['paciente_id'])) {
            header("Location: ../public/index.php");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fecha = $_POST['fecha'] ?? '';
            $hora = $_POST['hora'] ?? '';

            if (empty($fecha) || empty($hora)) {
                header("Location: ../public/citas.php?error=empty_fields");
                exit();
            }

            // 1. Obtener ID del psicólogo asignado
            // (Reutilizamos el modelo Estudiante para buscar esta info vital)
            $perfil = $this->estudianteModel->obtenerPorIdUsuario($_SESSION['user_id']);
            
            if (!$perfil || empty($perfil['id_psicologo_asignado'])) {
                // Si no tiene psicólogo, no puede agendar
                header("Location: ../public/citas.php?error=no_psychologist");
                exit();
            }

            // 2. Preparar datos para el Modelo Cita
            $this->citaModel->id_paciente = $_SESSION['paciente_id'];
            $this->citaModel->id_psicologo = $perfil['id_psicologo_asignado'];
            
            // Combinar fecha y hora para formato SQL Server (YYYY-MM-DD HH:MM:SS)
            $this->citaModel->fecha_hora = date('Y-m-d H:i:s', strtotime("$fecha $hora"));
            
            // Generar enlace (simulado en el modelo si viene vacío)
            $this->citaModel->enlace_zoom = ""; 

            // 3. Guardar
            if ($this->citaModel->reservar()) {
                header("Location: ../public/citas.php?success=reserved");
                exit();
            } else {
                header("Location: ../public/citas.php?error=server_error");
                exit();
            }
        }
    }

    // Helpers para la vista
    public function obtenerProximaCita($id_paciente) {
        return $this->citaModel->obtenerProxima($id_paciente);
    }
}

// ==========================================
// RUTAS
// ==========================================
if (isset($conn) && isset($_GET['action'])) {
    $controller = new CitaController($conn);

    switch ($_GET['action']) {
        case 'reservar':
            $controller->reservar();
            break;
    }
}
?>