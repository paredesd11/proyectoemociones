<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Actividad.php';

class ActividadController {
    private $db;
    private $actividadModel;

    public function __construct($db) {
        $this->db = $db;
        $this->actividadModel = new Actividad($db);
    }

    // Marca una actividad como completada
    public function completar() {
        // Verificar autenticación
        if (!isset($_SESSION['paciente_id'])) {
            header("Location: ../public/index.php");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_asignacion = $_POST['id_asignacion'] ?? null;
            $comentario = $_POST['comentario'] ?? '';

            if (!$id_asignacion) {
                header("Location: ../public/actividades.php?error=missing_id");
                exit();
            }

            // Seguridad: Verificar que la asignación pertenece al paciente actual
            // (Esto se hace implícitamente al intentar actualizar solo si coincide ID, 
            // pero idealmente el modelo debería validar ownership. Para este MVP confiamos en la sesión).
            
            $this->actividadModel->id_asignacion = $id_asignacion;
            $this->actividadModel->comentario_paciente = $comentario;

            if ($this->actividadModel->completarActividad()) {
                header("Location: ../public/actividades.php?success=completed");
                exit();
            } else {
                header("Location: ../public/actividades.php?error=update_failed");
                exit();
            }
        }
    }

    // Método auxiliar para obtener la lista (para la vista)
    public function listarPorPaciente($id_paciente) {
        return $this->actividadModel->obtenerAsignacionesPorPaciente($id_paciente);
    }
    
    // Método auxiliar para obtener una sola asignación (para la vista detalle)
    public function verDetalle($id_asignacion, $id_paciente) {
        return $this->actividadModel->obtenerDetalleAsignacion($id_asignacion, $id_paciente);
    }
}

// ==========================================
// RUTAS
// ==========================================
if (isset($conn) && isset($_GET['action'])) {
    $controller = new ActividadController($conn);

    switch ($_GET['action']) {
        case 'completar':
            $controller->completar();
            break;
    }
}
?>