# Portafolio Web – Manuel David Mercado Mendivil

Portafolio personal con inicio de sesión, registro de usuarios, roles (Administrador / Usuario estándar), panel de administración y descargas protegidas.

**Sitio en vivo:** https://portafoliomanueldavidmm.infinityfreeapp.com

## Tecnologías
- HTML5, CSS3 y JavaScript
- PHP (mysqli, sesiones, `password_hash` con bcrypt)
- MySQL (base de datos `roles`: tablas `roles` y `usuarios`)
- Servidor local: Laragon · Hosting: InfinityFree

## Estructura
| Carpeta | Contenido |
| --- | --- |
| `index.php` | Página principal del portafolio |
| `CSS/`, `JS/`, `imagenes/` | Estilos, scripts e imágenes |
| `php/` | Conexión, login, registro, sesión y descargas |
| `admin/` | Panel de administración de usuarios |
| `descargas/` | Archivos protegidos (solo con sesión) |
| `sql/` | Scripts de la base de datos |

## Requisitos
- PHP 8 o superior
- MySQL / MariaDB

## Instalación local (Laragon)
1. Copia el proyecto en `C:\laragon\www\portafolioManuel`.
2. Crea la base de datos ejecutando `sql/crear_bd.sql` en phpMyAdmin.
3. Copia `php/config.example.php` como `php/config.php` y ajusta los datos.
4. Abre `http://localhost/portafolioManuel`.

## Despliegue
- Los archivos se suben a la carpeta `htdocs` de InfinityFree por FTP.
- La base se importa con phpMyAdmin del hosting.
- `php/config.php` (credenciales) no se incluye en el repositorio.
