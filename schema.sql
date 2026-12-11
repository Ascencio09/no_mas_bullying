-- schema.sql - Tablas del proyecto "No Más Bullying"
-- En InfinityFree NO se usa CREATE DATABASE: crea la base desde el panel,
-- ábrela en phpMyAdmin, pestaña "Importar" y sube este archivo.

CREATE TABLE IF NOT EXISTS mensajes (
    id      INT NOT NULL AUTO_INCREMENT,
    nombre  VARCHAR(60)  NOT NULL DEFAULT 'Anónimo',
    correo  VARCHAR(120) NULL,
    mensaje VARCHAR(500) NOT NULL,
    fecha   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS suscriptores (
    id     INT NOT NULL AUTO_INCREMENT,
    correo VARCHAR(120) NOT NULL,
    fecha  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Encuesta booleana: 1 = Sí, 0 = No
CREATE TABLE IF NOT EXISTS encuestas (
    id        INT NOT NULL AUTO_INCREMENT,
    respuesta TINYINT(1) NOT NULL,
    fecha     TIMESTAMP  NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
