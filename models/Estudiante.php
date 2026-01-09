<?php
require_once __DIR__ . '/../config/database.php';

class Estudiante {
    private $conn;
    private $table = 'Pacientes'; // Nombre exacto de la tabla en SQL Server

    // Propiedades
    public $id_paciente;
    public $id_usuario;
    public $nombre_completo;
    public $carrera;
    public $nivel_ansiedad_inicial;
    public $id_psicologo_asignado;

    // Constructor
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Crea el perfil de estudiante después de registrar el usuario base
     */
    public function crearPerfil() {
        // Query para insertar en SQL Server
        $query = "INSERT INTO " . $this->table . " 
                  (id_usuario, nombre_completo, carrera) 
                  VALUES 
                  (:id_usuario, :nombre_completo, :carrera)";

        $stmt = $this->conn->prepare($query);

        // Limpieza de datos
        $this->nombre_completo = htmlspecialchars(strip_tags($this->nombre_completo));
        $this->carrera = htmlspecialchars(strip_tags($this->carrera));
        $this->id_usuario = htmlspecialchars(strip_tags($this->id_usuario));

        // Vincular parámetros
        $stmt->bindParam(':id_usuario', $this->id_usuario);
        $stmt->bindParam(':nombre_completo', $this->nombre_completo);
        $stmt->bindParam(':carrera', $this->carrera);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Obtiene los datos completos del estudiante por su ID de Usuario (Login)
     */
    public function obtenerPorIdUsuario($id_usuario) {
        $query = "SELECT p.*, u.email 
                  FROM " . $this->table . " p
                  JOIN Usuarios u ON p.id_usuario = u.id_usuario
                  WHERE p.id_usuario = :id_usuario";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_usuario', $id_usuario);
        $stmt->execute();

        // Si encontramos el perfil, llenamos el objeto
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id_paciente = $row['id_paciente'];
            $this->nombre_completo = $row['nombre_completo'];
            $this->carrera = $row['carrera'];
            $this->nivel_ansiedad_inicial = $row['nivel_ansiedad_inicial'];
            $this->id_psicologo_asignado = $row['id_psicologo_asignado'];
            return $row;
        }
        return null;
    }

    /**
     * Asigna un psicólogo al estudiante
     */
    public function asignarPsicologo($id_psicologo) {
        $query = "UPDATE " . $this->table . " 
                  SET id_psicologo_asignado = :id_psicologo 
                  WHERE id_paciente = :id_paciente";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_psicologo', $id_psicologo);
        $stmt->bindParam(':id_paciente', $this->id_paciente);

        return $stmt->execute();
    }
}
?>