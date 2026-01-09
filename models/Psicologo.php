<?php
require_once __DIR__ . '/../config/database.php';

class Psicologo {
    private $conn;
    private $table = 'Psicologos';

    // Propiedades
    public $id_psicologo;
    public $nombre_completo;
    public $especialidad;
    public $whatsapp;
    public $zoom_personal_link;
    public $descripcion;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Obtiene todos los psicólogos (Para la vista de selección o admin)
     */
    public function obtenerTodos() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY nombre_completo ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene los datos de un psicólogo por su ID
     */
    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_psicologo = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene el psicólogo asignado a un paciente específico
     */
    public function obtenerAsignado($id_paciente) {
        $query = "SELECT psi.* FROM " . $this->table . " psi
                  JOIN Pacientes p ON p.id_psicologo_asignado = psi.id_psicologo
                  WHERE p.id_paciente = :id_paciente";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_paciente', $id_paciente);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>