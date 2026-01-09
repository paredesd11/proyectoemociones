<?php
// Archivo: models/Usuario.php
require_once __DIR__ . '/../config/database.php';

class Usuario {
    private $conn;
    private $table = 'Usuarios';

    public function __construct($db) {
        $this->conn = $db;
    }

    // Método para validar credenciales
    public function login($email, $password) {
        // 1. Limpiar espacios
        $email = trim($email);
        $password = trim($password);

        // 2. Consulta segura
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        // 3. Obtener resultado
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // 4. Verificar la contraseña encriptada
            // IMPORTANTE: $password es lo que escribes, $row['password_hash'] es lo de la BD
            if (password_verify($password, $row['password_hash'])) {
                // Eliminar el hash del array antes de devolverlo por seguridad
                unset($row['password_hash']);
                return $row; // Devuelve los datos del usuario (id, rol, etc.)
            }
        }
        
        // Si no encuentra el email O la contraseña no coincide, retorna falso
        return false;
    }

    // Verificar si existe el email (para registro)
    public function emailExists($email) {
        $query = "SELECT id_usuario FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->fetch(PDO::FETCH_ASSOC)) {
            return true;
        }
        return false;
    }
}
?>