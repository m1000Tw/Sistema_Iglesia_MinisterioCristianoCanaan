-- SEMANA 6 · Migración no destructiva del sistema existente.
-- RESPALDA iglesia_db ANTES DE EJECUTAR. Ejecutar UNA SOLA VEZ sobre iglesia_db.
-- Requiere tener creada la tabla mantenimientos (iglesia_db.sql original).
-- No vuelvas a importar iglesia_db.sql ni borres tablas existentes.
USE iglesia_db;
ALTER TABLE mantenimientos
  ADD COLUMN cantidad INT NOT NULL DEFAULT 1 AFTER id_equipo,
  ADD COLUMN fecha_finalizacion DATE NULL AFTER fecha_mantenimiento;

-- Los registros históricos conservan su estado original "Realizado".
-- Los nuevos mantenimientos se crean como "En proceso" y se cierran como "Realizado".
