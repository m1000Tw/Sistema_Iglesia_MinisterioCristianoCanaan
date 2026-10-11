-- Ejecutar una sola vez en phpMyAdmin sobre iglesia_db.
USE iglesia_db;
ALTER TABLE asignaciones_equipos
  ADD COLUMN fecha_prevista DATE NULL AFTER fecha_asignacion,
  ADD COLUMN fecha_retorno DATE NULL AFTER fecha_devolucion,
  ADD COLUMN responsable_entrega VARCHAR(150) NULL AFTER observaciones;
CREATE TABLE IF NOT EXISTS notificaciones (
 id_notificacion INT AUTO_INCREMENT PRIMARY KEY,
 id_usuario INT NOT NULL,
 id_evento INT NOT NULL,
 tipo VARCHAR(30) NOT NULL,
 titulo VARCHAR(180) NOT NULL,
 detalle VARCHAR(255) DEFAULT NULL,
 leida TINYINT(1) NOT NULL DEFAULT 0,
 creada_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_destinatario_evento_tipo (id_usuario,id_evento,tipo),
 INDEX idx_usuario_pendiente (id_usuario,leida),
 CONSTRAINT fk_notificacion_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
 CONSTRAINT fk_notificacion_evento FOREIGN KEY (id_evento) REFERENCES eventos(id_evento) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
