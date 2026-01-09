<?php
require_once __DIR__ . '/../config/database.php';

class Cita {
    private $conn;
    private $table = 'Citas';

    // Propiedades
    public $id_cita;
    public $id_paciente;
    public $id_psicologo;
    public $fecha_hora;
    public $enlace_zoom;
    public $estado;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Obtiene la próxima cita confirmada más cercana (para mostrar en el Dashboard)
     */
    public function obtenerProxima($id_paciente) {
        // Usamos GETDATE() de SQL Server para comparar con la fecha actual
        $query = "SELECT TOP 1 c.*, p.nombre_completo as nombre_psicologo 
                  FROM " . $this->table . " c
                  JOIN Psicologos p ON c.id_psicologo = p.id_psicologo
                  WHERE c.id_paciente = :id_paciente 
                  AND c.fecha_hora >= GETDATE()
                  AND c.estado = 'programada'
                  ORDER BY c.fecha_hora ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_paciente', $id_paciente);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene todas las citas futuras del paciente
     */
    public function obtenerFuturas($id_paciente) {
        $query = "SELECT c.*, p.nombre_completo as nombre_psicologo 
                  FROM " . $this->table . " c
                  JOIN Psicologos p ON c.id_psicologo = p.id_psicologo
                  WHERE c.id_paciente = :id_paciente 
                  AND c.fecha_hora >= GETDATE()
                  ORDER BY c.fecha_hora ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_paciente', $id_paciente);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Agenda una nueva cita (El estudiante elige hora y el sistema genera link)
     */
    public function reservar() {
        // Validación básica: En un sistema real verificaríamos disponibilidad del psicólogo aquí.
        
        $query = "INSERT INTO " . $this->table . " 
                  (id_paciente, id_psicologo, fecha_hora, enlace_zoom, estado) 
                  VALUES 
                  (:id_paciente, :id_psicologo, :fecha_hora, :enlace_zoom, 'programada')";

        $stmt = $this->conn->prepare($query);

        // Generamos un enlace de Zoom simulado si no se provee uno
        // En producción, esto conectaría con la API de Zoom.
        if (empty($this->enlace_zoom)) {
             $this->enlace_zoom = "https://zoom.us/j/" . rand(1000000000, 9999999999) . "?pwd=mindcare";
        }

        $stmt->bindParam(':id_paciente', $this->id_paciente);
        $stmt->bindParam(':id_psicologo', $this->id_psicologo);
        $stmt->bindParam(':fecha_hora', $this->fecha_hora);
        $stmt->bindParam(':enlace_zoom', $this->enlace_zoom);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>