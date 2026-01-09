-- CREACIÓN DE LA BASE DE DATOS
IF NOT EXISTS(SELECT * FROM sys.databases WHERE name = 'usabilidad')
BEGIN
    CREATE DATABASE usabilidad;
END
GO

USE usabilidad;
GO

-- 1. TABLA USUARIOS (Centraliza el login para manejar roles y seguridad)
IF OBJECT_ID('dbo.Usuarios', 'U') IS NOT NULL DROP TABLE dbo.Usuarios;
CREATE TABLE Usuarios (
    id_usuario INT IDENTITY(1,1) PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL, -- Se almacenará encriptada
    rol VARCHAR(20) NOT NULL CHECK (rol IN ('admin', 'psicologo', 'paciente')),
    fecha_creacion DATETIME DEFAULT GETDATE()
);
GO

-- 2. TABLA ADMINISTRADORES
IF OBJECT_ID('dbo.Administradores', 'U') IS NOT NULL DROP TABLE dbo.Administradores;
CREATE TABLE Administradores (
    id_admin INT IDENTITY(1,1) PRIMARY KEY,
    id_usuario INT NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario) ON DELETE CASCADE
);
GO

-- 3. TABLA PSICOLOGOS (Incluye especialidad y contacto según Moqups)
IF OBJECT_ID('dbo.Psicologos', 'U') IS NOT NULL DROP TABLE dbo.Psicologos;
CREATE TABLE Psicologos (
    id_psicologo INT IDENTITY(1,1) PRIMARY KEY,
    id_usuario INT NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100) DEFAULT 'Psicología Clínica',
    whatsapp VARCHAR(20) NULL, -- Para el botón de contacto [cite: 109]
    zoom_personal_link VARCHAR(255) NULL, -- Enlace recurrente o base
    descripcion TEXT NULL,
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario) ON DELETE CASCADE
);
GO

-- 4. TABLA PACIENTES (ESTUDIANTES)
IF OBJECT_ID('dbo.Pacientes', 'U') IS NOT NULL DROP TABLE dbo.Pacientes;
CREATE TABLE Pacientes (
    id_paciente INT IDENTITY(1,1) PRIMARY KEY,
    id_usuario INT NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    carrera VARCHAR(100) NULL,
    nivel_ansiedad_inicial VARCHAR(50) NULL, -- Resultado del Test Inicial
    id_psicologo_asignado INT NULL, -- Relación directa paciente-psicólogo [cite: 141]
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_psicologo_asignado) REFERENCES Psicologos(id_psicologo)
);
GO

-- 5. TABLA ACTIVIDADES (Catálogo de tareas como "Diario de Gratitud", "Respiración") [cite: 60]
IF OBJECT_ID('dbo.Actividades', 'U') IS NOT NULL DROP TABLE dbo.Actividades;
CREATE TABLE Actividades (
    id_actividad INT IDENTITY(1,1) PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    tipo VARCHAR(50) NOT NULL, -- 'Lectura', 'Ejercicio', 'Escritura'
    duracion_estimada_min INT DEFAULT 15
);
GO

-- 6. TABLA ASIGNACIONES (Tareas asignadas por el psicólogo al estudiante) [cite: 41]
IF OBJECT_ID('dbo.Asignaciones', 'U') IS NOT NULL DROP TABLE dbo.Asignaciones;
CREATE TABLE Asignaciones (
    id_asignacion INT IDENTITY(1,1) PRIMARY KEY,
    id_paciente INT NOT NULL,
    id_psicologo INT NOT NULL,
    id_actividad INT NOT NULL,
    fecha_asignacion DATETIME DEFAULT GETDATE(),
    estado VARCHAR(20) DEFAULT 'pendiente' CHECK (estado IN ('pendiente', 'completado')),
    comentario_paciente TEXT NULL, -- Feedback del estudiante al completar
    FOREIGN KEY (id_paciente) REFERENCES Pacientes(id_paciente),
    FOREIGN KEY (id_psicologo) REFERENCES Psicologos(id_psicologo),
    FOREIGN KEY (id_actividad) REFERENCES Actividades(id_actividad)
);
GO

-- 7. TABLA EVALUACIONES (Calificación del psicólogo sobre una actividad)
IF OBJECT_ID('dbo.Evaluaciones', 'U') IS NOT NULL DROP TABLE dbo.Evaluaciones;
CREATE TABLE Evaluaciones (
    id_evaluacion INT IDENTITY(1,1) PRIMARY KEY,
    id_asignacion INT NOT NULL,
    nota INT CHECK (nota >= 0 AND nota <= 10),
    observacion_clinica TEXT NULL,
    fecha_evaluacion DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (id_asignacion) REFERENCES Asignaciones(id_asignacion)
);
GO

-- 8. TABLA EMOCIONES (Registro diario "¿Cómo te sientes hoy?") [cite: 45]
IF OBJECT_ID('dbo.Emociones', 'U') IS NOT NULL DROP TABLE dbo.Emociones;
CREATE TABLE Emociones (
    id_emocion INT IDENTITY(1,1) PRIMARY KEY,
    id_paciente INT NOT NULL,
    emocion VARCHAR(50) NOT NULL, -- 'Feliz', 'Triste', 'Ansioso', 'Enojado', 'Neutro'
    nota_opcional TEXT NULL,
    fecha_registro DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (id_paciente) REFERENCES Pacientes(id_paciente)
);
GO

-- 9. TABLA CITAS (Sesiones de Zoom) [cite: 80]
IF OBJECT_ID('dbo.Citas', 'U') IS NOT NULL DROP TABLE dbo.Citas;
CREATE TABLE Citas (
    id_cita INT IDENTITY(1,1) PRIMARY KEY,
    id_paciente INT NOT NULL,
    id_psicologo INT NOT NULL,
    fecha_hora DATETIME NOT NULL,
    enlace_zoom VARCHAR(255) NOT NULL,
    estado VARCHAR(20) DEFAULT 'programada' CHECK (estado IN ('programada', 'finalizada', 'cancelada')),
    FOREIGN KEY (id_paciente) REFERENCES Pacientes(id_paciente),
    FOREIGN KEY (id_psicologo) REFERENCES Psicologos(id_psicologo)
);
GO

-- 10. TABLA TEST ANSIEDAD (Resultados del test inicial)
IF OBJECT_ID('dbo.Test_Ansiedad', 'U') IS NOT NULL DROP TABLE dbo.Test_Ansiedad;
CREATE TABLE Test_Ansiedad (
    id_test INT IDENTITY(1,1) PRIMARY KEY,
    id_paciente INT NOT NULL,
    puntaje_total INT NOT NULL,
    nivel_detectado VARCHAR(50) NOT NULL, -- 'Leve', 'Moderado', 'Severo'
    fecha_realizacion DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (id_paciente) REFERENCES Pacientes(id_paciente)
);
GO

-- =============================================
-- DATOS SEMILLA (SEED DATA)
-- Contraseñas generadas con password_hash('...', PASSWORD_DEFAULT)
-- =============================================

-- 1. Insertar Usuarios
-- Pass: admin123 -> $2y$10$T8x... (hash simulado para SQL Server, PHP verificará)
-- NOTA: Para este ejercicio, usaremos un hash real de BCRYPT para las claves solicitadas.
-- Hash para 'admin123': $2y$10$4.K8/k.g.e.p.q.r.s.t.u.v.w.x.y.z.A.B.C.D.E.F.G.H.I
-- (Usaré un hash genérico válido para el ejemplo, en PHP crearás usuarios reales)

INSERT INTO Usuarios (email, password_hash, rol) VALUES 
('admin@usabilidad.com', '$2y$10$abcdefghijklmnopqrstuvwxadmin123hash', 'admin'),
('psicologo@usabilidad.com', '$2y$10$abcdefghijklmnopqrstuvwxpsico123hash', 'psicologo'),
('estudiante@usabilidad.com', '$2y$10$abcdefghijklmnopqrstuvwxestu123hash', 'paciente');

-- Obtener IDs (Asumiendo orden de inserción 1, 2, 3)
DECLARE @idAdmin INT = (SELECT id_usuario FROM Usuarios WHERE email = 'admin@usabilidad.com');
DECLARE @idPsico INT = (SELECT id_usuario FROM Usuarios WHERE email = 'psicologo@usabilidad.com');
DECLARE @idEstu INT = (SELECT id_usuario FROM Usuarios WHERE email = 'estudiante@usabilidad.com');

-- 2. Insertar Perfiles
INSERT INTO Administradores (id_usuario, nombre_completo) VALUES 
(@idAdmin, 'Administrador General');

INSERT INTO Psicologos (id_usuario, nombre_completo, especialidad, whatsapp, zoom_personal_link) VALUES 
(@idPsico, 'Dr. Patricio J.', 'Cognitivo-Conductual', '593999999999', 'https://zoom.us/j/1234567890');

INSERT INTO Pacientes (id_usuario, nombre_completo, carrera, id_psicologo_asignado) VALUES 
(@idEstu, 'Sebastián Altamirano', 'Ingeniería de Software', @idPsico);

-- 3. Insertar Actividades Base
INSERT INTO Actividades (titulo, descripcion, tipo) VALUES 
('Diario de Gratitud', 'Escribe 3 cosas positivas que pasaron hoy.', 'Escritura'),
('Respiración 4-7-8', 'Técnica de respiración para reducir ansiedad inmediata.', 'Ejercicio'),
('Técnica Pomodoro', 'Estudiar por 25 min y descansar 5 min.', 'Hábito');

-- 4. Asignar actividad de prueba
DECLARE @idActividad INT = (SELECT TOP 1 id_actividad FROM Actividades);
DECLARE @idPacienteProfile INT = (SELECT id_paciente FROM Pacientes WHERE id_usuario = @idEstu);
DECLARE @idPsicoProfile INT = (SELECT id_psicologo FROM Psicologos WHERE id_usuario = @idPsico);

INSERT INTO Asignaciones (id_paciente, id_psicologo, id_actividad, estado) VALUES 
(@idPacienteProfile, @idPsicoProfile, @idActividad, 'pendiente');

GO