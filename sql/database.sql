/* =========================================================
   BASE DE DATOS: usabilidad
   SCRIPT COMPLETO Y CORREGIDO – SQL SERVER
========================================================= */

-- 1. CREAR BASE DE DATOS (SI NO EXISTE)
IF DB_ID('usabilidad') IS NULL
BEGIN
    CREATE DATABASE usabilidad;
END
GO

USE usabilidad;
GO

/* =========================================================
   2. ELIMINAR TABLAS (ORDEN CORRECTO POR CLAVES FORÁNEAS)
========================================================= */
DROP TABLE IF EXISTS Test_Ansiedad;
DROP TABLE IF EXISTS Citas;
DROP TABLE IF EXISTS Emociones;
DROP TABLE IF EXISTS Evaluaciones;
DROP TABLE IF EXISTS Asignaciones;
DROP TABLE IF EXISTS Actividades;
DROP TABLE IF EXISTS Pacientes;
DROP TABLE IF EXISTS Psicologos;
DROP TABLE IF EXISTS Administradores;
DROP TABLE IF EXISTS Usuarios;
GO

/* =========================================================
   3. TABLA USUARIOS
========================================================= */
CREATE TABLE Usuarios (
    id_usuario INT IDENTITY(1,1) PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL
        CHECK (rol IN ('admin', 'psicologo', 'paciente')),
    fecha_creacion DATETIME DEFAULT GETDATE()
);
GO

/* =========================================================
   4. TABLA ADMINISTRADORES
========================================================= */
CREATE TABLE Administradores (
    id_admin INT IDENTITY(1,1) PRIMARY KEY,
    id_usuario INT NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    FOREIGN KEY (id_usuario)
        REFERENCES Usuarios(id_usuario)
        ON DELETE CASCADE
);
GO

/* =========================================================
   5. TABLA PSICÓLOGOS
========================================================= */
CREATE TABLE Psicologos (
    id_psicologo INT IDENTITY(1,1) PRIMARY KEY,
    id_usuario INT NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100) DEFAULT 'Psicología Clínica',
    whatsapp VARCHAR(20),
    zoom_personal_link VARCHAR(255),
    descripcion VARCHAR(MAX),
    FOREIGN KEY (id_usuario)
        REFERENCES Usuarios(id_usuario)
        ON DELETE CASCADE
);
GO

/* =========================================================
   6. TABLA PACIENTES
========================================================= */
CREATE TABLE Pacientes (
    id_paciente INT IDENTITY(1,1) PRIMARY KEY,
    id_usuario INT NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    carrera VARCHAR(100),
    nivel_ansiedad_inicial VARCHAR(50),
    id_psicologo_asignado INT,
    FOREIGN KEY (id_usuario)
        REFERENCES Usuarios(id_usuario)
        ON DELETE CASCADE,
    FOREIGN KEY (id_psicologo_asignado)
        REFERENCES Psicologos(id_psicologo)
);
GO

/* =========================================================
   7. TABLA ACTIVIDADES
========================================================= */
CREATE TABLE Actividades (
    id_actividad INT IDENTITY(1,1) PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descripcion VARCHAR(MAX) NOT NULL,
    tipo VARCHAR(50) NOT NULL,
    duracion_estimada_min INT DEFAULT 15
);
GO

/* =========================================================
   8. TABLA ASIGNACIONES
========================================================= */
CREATE TABLE Asignaciones (
    id_asignacion INT IDENTITY(1,1) PRIMARY KEY,
    id_paciente INT NOT NULL,
    id_psicologo INT NOT NULL,
    id_actividad INT NOT NULL,
    fecha_asignacion DATETIME DEFAULT GETDATE(),
    estado VARCHAR(20) DEFAULT 'pendiente'
        CHECK (estado IN ('pendiente', 'completado')),
    comentario_paciente VARCHAR(MAX),
    FOREIGN KEY (id_paciente) REFERENCES Pacientes(id_paciente),
    FOREIGN KEY (id_psicologo) REFERENCES Psicologos(id_psicologo),
    FOREIGN KEY (id_actividad) REFERENCES Actividades(id_actividad)
);
GO

/* =========================================================
   9. TABLA EVALUACIONES
========================================================= */
CREATE TABLE Evaluaciones (
    id_evaluacion INT IDENTITY(1,1) PRIMARY KEY,
    id_asignacion INT NOT NULL,
    nota INT CHECK (nota BETWEEN 0 AND 10),
    observacion_clinica VARCHAR(MAX),
    fecha_evaluacion DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (id_asignacion)
        REFERENCES Asignaciones(id_asignacion)
);
GO

/* =========================================================
   10. TABLA EMOCIONES
========================================================= */
CREATE TABLE Emociones (
    id_emocion INT IDENTITY(1,1) PRIMARY KEY,
    id_paciente INT NOT NULL,
    emocion VARCHAR(50) NOT NULL,
    nota_opcional VARCHAR(MAX),
    fecha_registro DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (id_paciente)
        REFERENCES Pacientes(id_paciente)
);
GO

/* =========================================================
   11. TABLA CITAS
========================================================= */
CREATE TABLE Citas (
    id_cita INT IDENTITY(1,1) PRIMARY KEY,
    id_paciente INT NOT NULL,
    id_psicologo INT NOT NULL,
    fecha_hora DATETIME NOT NULL,
    enlace_zoom VARCHAR(255) NOT NULL,
    estado VARCHAR(20) DEFAULT 'programada'
        CHECK (estado IN ('programada', 'finalizada', 'cancelada')),
    FOREIGN KEY (id_paciente) REFERENCES Pacientes(id_paciente),
    FOREIGN KEY (id_psicologo) REFERENCES Psicologos(id_psicologo)
);
GO

/* =========================================================
   12. TABLA TEST DE ANSIEDAD
========================================================= */
CREATE TABLE Test_Ansiedad (
    id_test INT IDENTITY(1,1) PRIMARY KEY,
    id_paciente INT NOT NULL,
    puntaje_total INT NOT NULL,
    nivel_detectado VARCHAR(50) NOT NULL,
    fecha_realizacion DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (id_paciente)
        REFERENCES Pacientes(id_paciente)
);
GO

/* =========================================================
   13. DATOS SEMILLA
========================================================= */

INSERT INTO Usuarios (email, password_hash, rol) VALUES
('admin@usabilidad.com',     'hash_admin',  'admin'),
('psicologo@usabilidad.com', 'hash_psico',  'psicologo'),
('estudiante@usabilidad.com','hash_paciente','paciente');

DECLARE @idAdmin INT     = (SELECT id_usuario FROM Usuarios WHERE rol='admin');
DECLARE @idPsico INT     = (SELECT id_usuario FROM Usuarios WHERE rol='psicologo');
DECLARE @idPaciente INT  = (SELECT id_usuario FROM Usuarios WHERE rol='paciente');

DECLARE @idAdmin INT;

SELECT @idAdmin = id_usuario
FROM Usuarios
WHERE email = 'admin@usabilidad.com';

INSERT INTO Administradores (id_usuario, nombre_completo)
VALUES (@idAdmin, 'Administrador General');


INSERT INTO Psicologos (id_usuario, nombre_completo, especialidad, whatsapp, zoom_personal_link)
SELECT 
    id_usuario,
    'Dr. Patricio J.',
    'Cognitivo Conductual',
    '593999999999',
    'https://zoom.us/j/123456789'
FROM Usuarios
WHERE email = 'psicologo@usabilidad.com';

INSERT INTO Pacientes (id_usuario, nombre_completo, carrera, id_psicologo_asignado)
SELECT 
    u.id_usuario,
    'Sebastián Altamirano',
    'Ingeniería de Software',
    p.id_psicologo
FROM Usuarios u
JOIN Psicologos p 
    ON p.id_usuario = (
        SELECT id_usuario 
        FROM Usuarios 
        WHERE email = 'psicologo@usabilidad.com'
    )
WHERE u.email = 'estudiante@usabilidad.com';

INSERT INTO Actividades (titulo, descripcion, tipo) VALUES
('Diario de Gratitud', 'Escribe 3 cosas positivas del día', 'Escritura'),
('Respiración 4-7-8', 'Técnica de respiración', 'Ejercicio'),
('Pomodoro', '25 minutos estudio, 5 descanso', 'Hábito');

DECLARE @idActividad INT = (SELECT TOP 1 id_actividad FROM Actividades);

INSERT INTO Asignaciones (id_paciente, id_psicologo, id_actividad)
SELECT 
    p.id_paciente,
    ps.id_psicologo,
    a.id_actividad
FROM Pacientes p
JOIN Psicologos ps 
    ON ps.id_usuario = (
        SELECT id_usuario 
        FROM Usuarios 
        WHERE email = 'psicologo@usabilidad.com'
    )
JOIN Actividades a 
    ON a.titulo = 'Diario de Gratitud'
WHERE p.nombre_completo = 'Sebastián Altamirano';

GO

------------------------------
--**************************--
------------------------------

INSERT INTO Usuarios (email, password_hash, rol)
VALUES
('admin@admin.com', 'admin12345', 'admin'),
('psicologo1@psicologo.com', 'psicologo1', 'psicologo'),
('estudiante1@estudiante.com', 'estudiante1', 'paciente');

SELECT email, password_hash FROM Usuarios;

UPDATE Usuarios
SET password_hash = '$2y$10$rx17yrw9qDRS9pFbvbzBJ.ItpAsRsK3dK4EXOPaFCQZrVF2jqkage'
WHERE email = 'admin@admin.com';

UPDATE Usuarios
SET password_hash = '$2y$10$XfWWtRxPcr4gX27REs7Co.lnF4I83RTeztr7MA.CAxcaoiO/3lFT2'
WHERE email = 'psicologo1@psicologo.com';

UPDATE Usuarios
SET password_hash = '$2y$10$9JjdTwXVBkonsYHO5m3HPONN7ERKfFd5r.F4kopv/Ij7CimRqGWAi'
WHERE email = 'estudiante1@estudiante.com';

select * from usuarios;

select * from Actividades;

