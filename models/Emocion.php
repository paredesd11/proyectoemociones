<?php
require_once __DIR__ . '/../config/database.php';

class Emocion {
    private $conn;
    private $table = 'Emociones';

    // Propiedades
    public $id_emocion;
    public $id_paciente;
    public $emocion;
    public $nota_opcional;
    public $fecha_registro;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Registra una nueva emoción diaria
     */
    public function registrar() {
        $query = "INSERT INTO " . $this->table . " 
                  (id_paciente, emocion, nota_opcional) 
                  VALUES 
                  (:id_paciente, :emocion, :nota_opcional)";

        $stmt = $this->conn->prepare($query);

        // Limpieza
        $this->emocion = htmlspecialchars(strip_tags($this->emocion));
        $this->nota_opcional = htmlspecialchars(strip_tags($this->nota_opcional));

        // Binding
        $stmt->bindParam(':id_paciente', $this->id_paciente);
        $stmt->bindParam(':emocion', $this->emocion);
        $stmt->bindParam(':nota_opcional', $this->nota_opcional);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Obtiene el historial de emociones de un paciente (Últimos 7 registros)
     * Útil para gráficas y seguimiento
     */
    public function obtenerHistorial($id_paciente) {
        // Ordenamos descendente para obtener los más recientes, luego el frontend puede invertirlo si necesita gráfica cronológica
        $query = "SELECT TOP 7 emocion, fecha_registro, nota_opcional 
                  FROM " . $this->table . " 
                  WHERE id_paciente = :id_paciente 
                  ORDER BY fecha_registro DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_paciente', $id_paciente);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>