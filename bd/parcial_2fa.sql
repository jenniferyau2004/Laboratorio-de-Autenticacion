-- =============================================================
--  Parcial Práctico 2FA – Base de datos, tablas y usuarios MySQL
--  Ejecutar completo en phpMyAdmin (pestaña SQL o Importar) con root.
--  OJO: borra y vuelve a crear la base parcial_2fa (base limpia).
-- =============================================================

DROP DATABASE IF EXISTS parcial_2fa;
CREATE DATABASE parcial_2fa CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE parcial_2fa;

-- -------------------------------------------------------------
-- Tabla 1: usuarios
-- -------------------------------------------------------------
CREATE TABLE usuarios_1 (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    Nombre          VARCHAR(60)   NOT NULL,
    Apellido        VARCHAR(60)   NOT NULL,
    Sexo            ENUM('M','F') NOT NULL,
    Usuario         VARCHAR(30)   NOT NULL,
    correo          VARCHAR(120)  NOT NULL,
    HashMagic       VARCHAR(255)  NOT NULL,          -- contraseña con password_hash()
    secret_2fa      VARCHAR(255)  NULL,              -- secreto de Google Authenticator (base32)
    activo_2fa      TINYINT(1)    NOT NULL DEFAULT 0, -- 1 = ya escaneó el QR y confirmó el código
    FechaDelSistema DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_usuario (Usuario),
    UNIQUE KEY uk_correo  (correo)
);

-- -------------------------------------------------------------
-- Tabla 2: intentos de inicio de sesión
-- -------------------------------------------------------------
CREATE TABLE intentos_login (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    Usuario            VARCHAR(120) NOT NULL,
    ipRemoto           VARCHAR(45)  NOT NULL,
    deteccion_anomalia TINYINT(1)   NOT NULL DEFAULT 0,  -- 1 = éxito, 0 = fallido
    FechaDelSistema    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Usuario de prueba -> usuario: prueba  /  contraseña: Prueba123
INSERT INTO usuarios_1 (Nombre, Apellido, Sexo, Usuario, correo, HashMagic)
VALUES ('Usuario', 'Prueba', 'M', 'prueba', 'prueba@utp.ac.pa',
        '$2y$12$7x5YZ4gQSc2apxMciILSLuBfvOrFw9ULmB3LP8XkL/hw7tNd46ACS');

-- =============================================================
--  Usuarios MySQL con privilegios mínimos (NO se usa root)
-- =============================================================
DROP USER IF EXISTS 'usuario_2fa'@'localhost';
DROP USER IF EXISTS 'consulta_2fa'@'localhost';

-- 1) Usuario de la aplicación: solo leer, insertar y actualizar (sin DELETE, DROP, ALTER...)
CREATE USER 'usuario_2fa'@'localhost' IDENTIFIED BY '123456';
GRANT SELECT, INSERT, UPDATE ON parcial_2fa.* TO 'usuario_2fa'@'localhost';

-- 2) Usuario de consulta/reportes: solo lectura
CREATE USER 'consulta_2fa'@'localhost' IDENTIFIED BY 'consulta123';
GRANT SELECT ON parcial_2fa.* TO 'consulta_2fa'@'localhost';

FLUSH PRIVILEGES;

-- =============================================================
--  Comando para VER los privilegios concedidos
-- =============================================================
SHOW GRANTS FOR 'usuario_2fa'@'localhost';
SHOW GRANTS FOR 'consulta_2fa'@'localhost';
