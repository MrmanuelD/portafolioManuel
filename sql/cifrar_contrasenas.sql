-- =====================================================
-- PASO 1 PARA CIFRAR LAS CONTRASEÑAS
-- Antes guardábamos la contraseña tal cual. Ahora se guarda
-- el hash de bcrypt, que mide 60 caracteres, así que la columna
-- tiene que ser más grande. Se deja en 255 por si acaso.
--
-- Después de correr esto, abre en el navegador:
--   http://localhost/portafolio/php/cifrar_contrasenas.php
-- para convertir las contraseñas que ya estaban guardadas.
-- =====================================================

USE roles;

ALTER TABLE usuarios MODIFY contrasena VARCHAR(255) NOT NULL;
