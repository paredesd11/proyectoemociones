<?php
// ARCHIVO: controllers/AuthController.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Estudiante.php';

class AuthController {
    private $db;
    private $usuarioModel;
    private $estudianteModel;

    public function __construct($db) {
        $this->db = $db;
        $this->usuarioModel = new Usuario($db);
        $this->estudianteModel = new Estudiante($db);
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 1. LIMPIEZA DE DATOS (trim quita espacios invisibles al inicio y final)
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            // 2. Verificar credenciales
            $user = $this->usuarioModel->login($email, $password);

            if ($user) {
                // 3. REGENERAR ID (Seguridad)
                session_regenerate_id(true);

                // 4. GUARDAR DATOS EN SESIÓN
                $_SESSION['user_id'] = $user['id_usuario'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['rol'];
                $_SESSION['user_name'] = 'Usuario'; // Valor por defecto

                // Obtener datos extra si es paciente
                if ($user['rol'] === 'paciente') {
                    $perfil = $this->estudianteModel->obtenerPorIdUsuario($user['id_usuario']);
                    if ($perfil) {
                        $_SESSION['paciente_id'] = $perfil['id_paciente'];
                        $_SESSION['user_name'] = $perfil['nombre_completo'];
                        $_SESSION['has_psychologist'] = !empty($perfil['id_psicologo_asignado']);
                    }
                } elseif ($user['rol'] === 'admin') {
                    $_SESSION['user_name'] = 'Administrador';
                } elseif ($user['rol'] === 'psicologo') {
                    $_SESSION['user_name'] = 'Psicólogo';
                }

                // 5. IMPORTANTE: Guardar y cerrar sesión antes de redirigir
                session_write_close();

                // 6. Redirigir al dashboard
                header("Location: ../public/dashboard.php");
                exit();
            } else {
                // Error de contraseña
                header("Location: ../public/login.php?error=invalid_credentials");
                exit();
            }
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);
            $carrera = trim($_POST['carrera']);

            if ($this->usuarioModel->emailExists($email)) {
                header("Location: ../public/register.php?error=email_exists");
                exit();
            }

            try {
                $this->db->beginTransaction();

                // Crear Hash seguro
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insertar Usuario Manualmente
                $stmt = $this->db->prepare("INSERT INTO Usuarios (email, password_hash, rol) VALUES (:email, :pass, 'paciente')");
                $stmt->execute([':email' => $email, ':pass' => $hashed_password]);
                $id_usuario = $this->db->lastInsertId();

                // Crear Perfil
                $this->estudianteModel->id_usuario = $id_usuario;
                $this->estudianteModel->nombre_completo = $nombre;
                $this->estudianteModel->carrera = $carrera;
                $this->estudianteModel->crearPerfil();

                $this->db->commit();
                header("Location: ../public/login.php?success=registered");
                exit();

            } catch (Exception $e) {
                $this->db->rollBack();
                header("Location: ../public/register.php?error=server_error");
                exit();
            }
        }
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        header("Location: ../public/index.php");
        exit();
    }
}

// ROUTER
if (isset($conn)) {
    $auth = new AuthController($conn);
    $action = $_GET['action'] ?? '';

    if ($action === 'login') {
        $auth->login();
    } elseif ($action === 'register') {
        $auth->register();
    } elseif ($action === 'logout') {
        $auth->logout();
    }
}
?>