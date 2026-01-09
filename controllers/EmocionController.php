<?php
// Solo iniciar sesión si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Emocion.php';

class EmocionController {
    private $db;
    private $emocionModel;

    public function __construct($db) {
        $this->db = $db;
        $this->emocionModel = new Emocion($db);
    }

    // Procesa el formulario de registro emocional
    public function registrar() {
        // Verificar autenticación
        if (!isset($_SESSION['paciente_id'])) {
            header("Location: ../public/index.php");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Recoger datos del formulario
            $emocion = $_POST['emocion'] ?? '';
            $nota = $_POST['nota'] ?? ''; // Opcional
            
            // Validar que se seleccionó una emoción
            if (empty($emocion)) {
                header("Location: ../public/dashboard.php?error=missing_emotion");
                exit();
            }

            // Asignar datos al modelo
            $this->emocionModel->id_paciente = $_SESSION['paciente_id'];
            $this->emocionModel->emocion = $emocion;
            $this->emocionModel->nota_opcional = $nota;

            // Intentar guardar
            if ($this->emocionModel->registrar()) {
                // Éxito: Redirigir al dashboard con mensaje positivo
                header("Location: ../public/dashboard.php?success=emotion_saved");
                exit();
            } else {
                header("Location: ../public/dashboard.php?error=save_failed");
                exit();
            }
        }
    }

    // Método auxiliar para obtener historial (para usar dentro de las vistas)
    public function obtenerHistorialPaciente($id_paciente) {
        return $this->emocionModel->obtenerHistorial($id_paciente);
    }
}

// ==========================================
// MANEJO DE RUTAS
// ==========================================
// Permite llamar a este archivo directamente desde un form action
// Ejemplo: action="../controllers/EmocionController.php?action=registrar"

if (isset($conn) && isset($_GET['action'])) {
    $controller = new EmocionController($conn);

    switch ($_GET['action']) {
        case 'registrar':
            $controller->registrar();
            break;
    }
}
?>