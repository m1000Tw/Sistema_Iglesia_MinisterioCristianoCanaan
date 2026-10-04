USE iglesia_db;

-- =====================================================
-- SISTEMA WEB DE GESTIÓN CRISTIANA
-- Inventario, Miembros y Asistencia
-- =====================================================

-- =========================
-- FAMILIAS
-- =========================

CREATE TABLE familias (
    id_familia INT AUTO_INCREMENT PRIMARY KEY,
    nombre_familia VARCHAR(100) NOT NULL,
    direccion VARCHAR(255),
    telefono VARCHAR(20),
    estado TINYINT(1) NOT NULL DEFAULT 1,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- =========================
-- MIEMBROS
-- =========================

CREATE TABLE miembros (
    id_miembro INT AUTO_INCREMENT PRIMARY KEY,
    id_familia INT NULL,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    fecha_nacimiento DATE NULL,
    sexo VARCHAR(20) NULL,
    telefono VARCHAR(20) NULL,
    correo VARCHAR(150) NULL,
    direccion VARCHAR(255) NULL,
    fecha_ingreso DATE NULL,
    estado VARCHAR(30) NOT NULL DEFAULT 'Activo',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_miembro_familia
        FOREIGN KEY (id_familia)
        REFERENCES familias(id_familia)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- =========================
-- MINISTERIOS
-- =========================

CREATE TABLE ministerios (
    id_ministerio INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255),
    responsable VARCHAR(150),
    estado TINYINT(1) NOT NULL DEFAULT 1,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- =========================
-- MIEMBROS - MINISTERIOS
-- =========================

CREATE TABLE miembro_ministerio (
    id_miembro_ministerio INT AUTO_INCREMENT PRIMARY KEY,
    id_miembro INT NOT NULL,
    id_ministerio INT NOT NULL,
    cargo VARCHAR(100),
    fecha_asignacion DATE,
    estado TINYINT(1) NOT NULL DEFAULT 1,

    CONSTRAINT fk_mm_miembro
        FOREIGN KEY (id_miembro)
        REFERENCES miembros(id_miembro)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_mm_ministerio
        FOREIGN KEY (id_ministerio)
        REFERENCES ministerios(id_ministerio)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- =========================
-- USUARIOS DEL SISTEMA
-- =========================

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_miembro INT NULL,
    nombre_usuario VARCHAR(80) NOT NULL UNIQUE,
    correo VARCHAR(150) NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(50) NOT NULL DEFAULT 'USUARIO',
    estado TINYINT(1) NOT NULL DEFAULT 1,
    ultimo_acceso DATETIME NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_usuario_miembro
        FOREIGN KEY (id_miembro)
        REFERENCES miembros(id_miembro)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- =========================
-- CATEGORÍAS DE INVENTARIO
-- =========================

CREATE TABLE categorias_equipos (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255),
    estado TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- =========================
-- INVENTARIO / EQUIPOS
-- =========================

CREATE TABLE equipos (
    id_equipo INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT NULL,
    codigo_interno VARCHAR(50) UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    descripcion VARCHAR(255),
    marca VARCHAR(100),
    modelo VARCHAR(100),
    numero_serie VARCHAR(100),
    cantidad INT NOT NULL DEFAULT 1,
    ubicacion VARCHAR(150),
    estado VARCHAR(50) NOT NULL DEFAULT 'Disponible',
    fecha_adquisicion DATE NULL,
    observaciones TEXT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_equipo_categoria
        FOREIGN KEY (id_categoria)
        REFERENCES categorias_equipos(id_categoria)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- =========================
-- ASIGNACIONES DE EQUIPOS
-- =========================

CREATE TABLE asignaciones_equipos (
    id_asignacion INT AUTO_INCREMENT PRIMARY KEY,
    id_equipo INT NOT NULL,
    id_miembro INT NULL,
    id_ministerio INT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    fecha_asignacion DATE NOT NULL,
    fecha_devolucion DATE NULL,
    estado VARCHAR(30) NOT NULL DEFAULT 'Asignado',
    observaciones VARCHAR(255),

    CONSTRAINT fk_asignacion_equipo
        FOREIGN KEY (id_equipo)
        REFERENCES equipos(id_equipo)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_asignacion_miembro
        FOREIGN KEY (id_miembro)
        REFERENCES miembros(id_miembro)
        ON UPDATE CASCADE
        ON DELETE SET NULL,

    CONSTRAINT fk_asignacion_ministerio
        FOREIGN KEY (id_ministerio)
        REFERENCES ministerios(id_ministerio)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- =========================
-- MANTENIMIENTO DE EQUIPOS
-- =========================

CREATE TABLE mantenimientos (
    id_mantenimiento INT AUTO_INCREMENT PRIMARY KEY,
    id_equipo INT NOT NULL,
    tipo VARCHAR(50) NOT NULL,
    descripcion TEXT,
    fecha_mantenimiento DATE NOT NULL,
    responsable VARCHAR(150),
    costo DECIMAL(10,2) DEFAULT 0.00,
    estado VARCHAR(30) DEFAULT 'Realizado',
    proximo_mantenimiento DATE NULL,

    CONSTRAINT fk_mantenimiento_equipo
        FOREIGN KEY (id_equipo)
        REFERENCES equipos(id_equipo)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- =========================
-- EVENTOS
-- =========================

CREATE TABLE eventos (
    id_evento INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion VARCHAR(255),
    fecha DATE NOT NULL,
    hora_inicio TIME NULL,
    hora_fin TIME NULL,
    lugar VARCHAR(150),
    estado VARCHAR(30) NOT NULL DEFAULT 'Programado',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


-- =========================
-- ASISTENCIA
-- =========================

CREATE TABLE asistencias (
    id_asistencia INT AUTO_INCREMENT PRIMARY KEY,
    id_evento INT NOT NULL,
    id_miembro INT NOT NULL,
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado VARCHAR(30) NOT NULL DEFAULT 'Presente',
    observaciones VARCHAR(255),

    CONSTRAINT fk_asistencia_evento
        FOREIGN KEY (id_evento)
        REFERENCES eventos(id_evento)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_asistencia_miembro
        FOREIGN KEY (id_miembro)
        REFERENCES miembros(id_miembro)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT uq_asistencia_evento_miembro
        UNIQUE (id_evento, id_miembro)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;