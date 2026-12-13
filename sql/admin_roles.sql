-- =====================================================
-- MIGRACIÓN PARA EL PANEL DE ADMINISTRADOR
-- Base de datos: roles
-- 1) Quita el índice UNIQUE de id_rol (solo dejaba 1 usuario por rol)
-- 2) Agrega la columna estado (1 = activo, 0 = inactivo)
-- 3) Hace que el nombre de usuario no se pueda repetir
-- 4) Relaciona usuarios.id_rol con roles.id
-- =====================================================

USE roles;

ALTER TABLE usuarios DROP INDEX `id`;

ALTER TABLE usuarios
    ADD COLUMN estado TINYINT(1) NOT NULL DEFAULT 1 AFTER id_rol,
    ADD UNIQUE KEY uq_usuario (usuario),
    ADD KEY idx_rol (id_rol),
    ADD CONSTRAINT fk_usuarios_rol FOREIGN KEY (id_rol) REFERENCES roles (id);

-- quitar el espacio que sobraba en "Administrador "
UPDATE roles SET descripcion = TRIM(descripcion);
