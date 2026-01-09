<?php
require_once __DIR__ . '/../config/database.php';

class Actividad {
    private $conn;
    private $table_act = 'Actividades';
    private $table_asig = 'Asignaciones';

    // Propiedades para manipulación
    public $id_asignacion;
    public $comentario_paciente;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Obtiene todas las actividades asignadas a un estudiante específico.
     * Separa por estado (pendiente/completado) para la vista.
     */
    public function obtenerAsignacionesPorPaciente($id_paciente) {
        $query = "SELECT 
                    asig.id_asignacion,
                    asig.estado,
                    asig.fecha_asignacion,
                    act.titulo,
                    act.descripcion,
                    act.tipo,
                    act.duracion_estimada_min,
                    psi.nombre_completo as nombre_psicologo
                  FROM " . $this->table_asig . " asig
                  JOIN " . $this->table_act . " act ON asig.id_actividad = act.id_actividad
                  JOIN Psicologos psi ON asig.id_psicologo = psi.id_psicologo
                  WHERE asig.id_paciente = :id_paciente
                  ORDER BY asig.fecha_asignacion DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_paciente', $id_paciente);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene los detalles de una asignación específica (para la vista individual)
     */
    public function obtenerDetalleAsignacion($id_asignacion, $id_paciente) {
        $query = "SELECT 
                    asig.*,
                    act.titulo,
                    act.descripcion,
                    act.tipo,
                    act.duracion_estimada_min
                  FROM " . $this->table_asig . " asig
                  JOIN " . $this->table_act . " act ON asig.id_actividad = act.id_actividad
                  WHERE asig.id_asignacion = :id_asignacion 
                  AND asig.id_paciente = :id_paciente"; // Seguridad: solo el dueño puede verla

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_asignacion', $id_asignacion);
        $stmt->bindParam(':id_paciente', $id_paciente);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Marca una actividad como completada por el estudiante
     */
    public function completarActividad() {
        $query = "UPDATE " . $this->table_asig . " 
                  SET estado = 'completado', 
                      comentario_paciente = :comentario 
                  WHERE id_asignacion = :id_asignacion";

        $stmt = $this->conn->prepare($query);

        $this->comentario_paciente = htmlspecialchars(strip_tags($this->comentario_paciente));

        $stmt->bindParam(':comentario', $this->comentario_paciente);
        $stmt->bindParam(':id_asignacion', $this->id_asignacion);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>