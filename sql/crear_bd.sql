-- =====================================================
-- BASE DE DATOS COMPLETA: roles
-- Este script crea todo desde cero (por si hay que montar
-- el proyecto en otra computadora o mostrar cómo se hizo).
--
-- OJO: si ya tienes la base "roles" funcionando, NO corras
-- este archivo; corre mejor "cifrar_contrasenas.sql" y luego
-- abre php/cifrar_contrasenas.php para cifrar las que ya tienes.
-- =====================================================

CREATE DATABASE IF NOT EXISTS roles
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE roles;

-- ---------- tabla de roles ----------
-- solo hay dos: el administrador y el usuario normal
CREATE TABLE IF NOT EXISTS roles (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    descripcion VARCHAR(50) NOT NULL
);

INSERT INTO roles (id, descripcion) VALUES
    (1, 'Administrador'),
    (2, 'UsuarioEstandar');

-- ---------- tabla de usuarios ----------
CREATE TABLE IF NOT EXISTS usuarios (
    id         INT AUTO_INCREMENT PRIMARY KEY,   -- identificador único
    Nombre     VARCHAR(100) NOT NULL,            -- nombre completo
    usuario    VARCHAR(100) NOT NULL,            -- con lo que se inicia sesión (no se puede repetir)

    -- aquí NO va la contraseña, va su hash de bcrypt.
    -- El hash mide 60 caracteres, pero se deja en 255 por si
    -- PHP cambia de algoritmo más adelante (por ejemplo a Argon2)
    contrasena VARCHAR(255) NOT NULL,

    id_rol     INT NOT NULL DEFAULT 2,           -- 1 = admin, 2 = usuario estándar
    estado     TINYINT(1) NOT NULL DEFAULT 1,    -- 1 = activo, 0 = inactivo

    UNIQUE KEY uq_usuario (usuario),
    KEY idx_rol (id_rol),
    CONSTRAINT fk_usuarios_rol FOREIGN KEY (id_rol) REFERENCES roles (id)
);

-- ---------- primer administrador ----------
-- sin al menos un admin no habría forma de entrar al panel.
-- Usuario: admin   Contraseña: admin123
-- (lo raro de abajo es el hash; cámbiale la contraseña desde el panel después)
INSERT INTO usuarios (Nombre, usuario, contrasena, id_rol, estado) VALUES
    ('Administrador', 'admin', '$2y$10$kfpWwnS3LPwtAlrOMTktG.5RzTzRYAnwCiajGnTFFdpcQcgf28aa6', 1, 1);
