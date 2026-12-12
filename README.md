# Página Software

Portal web que reúne **60 proyectos** hechos con fines educativos por estudiantes de DSW (Desarrollo de Software). La página principal (`index.html`) muestra los 11 mejores proyectos como destacados y un directorio con todos los demás. Cada proyecto vive en su propia carpeta y se abre desde el portal.

> Todo el contenido es una representación **con fines educativos y sin ánimo comercial**. Las marcas que aparecen (aerolíneas, cines, tiendas, etc.) pertenecen a sus dueños y aquí solo se imitan como ejercicio.

- Repositorio: <https://github.com/P4NCHOG4MES/Pagina-Software>
- Instagram de la 11.ª generación: <https://www.instagram.com/3ro.dsw_promo2024/>
- Demo en línea: _(agrega aquí el enlace cuando lo publiques)_

## Proyectos destacados

Cinépolis · Hospital San Pedro · TodoTicket · AutoDrive · Starlila SV · Pastelería Carlita Joya · Don Beto · NetInspire · Portal educativo MUCI · Portal educativo ESMATE · DataNerdsCentral

Los otros proyectos están en la sección **Todos los proyectos** de la página principal.

## Tecnologías

- HTML, CSS y JavaScript (sin frameworks en el portal)
- PHP 8 con **SQLite** como base de datos interna
- Páginas adaptables a celular, tablet, laptop y monitores 2K/4K

## Requisitos

- PHP 8.0 o superior con la extensión `pdo_sqlite` (viene activada en XAMPP y en casi todos los hostings)
- Un servidor web: Apache (XAMPP, Laragon…) o cualquier hosting con PHP
- **No hace falta MySQL ni configurar conexiones externas**

## Cómo usarlo en tu computadora

1. Descarga o clona el repositorio:
   ```bash
   git clone https://github.com/P4NCHOG4MES/Pagina-Software.git
   ```
2. Copia la carpeta dentro de `htdocs` de XAMPP (por ejemplo `C:\xampp\htdocs\Software`).
3. Inicia **Apache** desde el panel de XAMPP.
4. Abre <http://localhost/Software/dsw_prueba.php>. Debe mostrar **OK** en SQLite y en la carpeta `dsw_data`. Si dice **FALLA**, activa `extension=pdo_sqlite` en `php.ini` o dale permiso de escritura a la carpeta `dsw_data`.
5. Abre <http://localhost/Software/> y navega por los proyectos.

## Cómo subirlo a un hosting gratuito

1. Sube todo el contenido del repositorio a la carpeta pública del hosting (`htdocs` o `public_html`).
2. Abre `https://tu-dominio/dsw_prueba.php` y confirma que todo salga **OK**.
3. **Borra `dsw_prueba.php` del servidor** cuando termines.
4. **Borra el archivo `.sqlite` de `dsw_data/` antes de subirlo**, para que el sitio cree una base limpia. Así no heredas los usuarios de prueba del repositorio.
5. Si vuelves a subir el sitio, no sobrescribas la carpeta `dsw_data`, porque ahí se guardan los datos reales.

## Base de datos

Todos los proyectos comparten un único archivo SQLite dentro de `dsw_data/`. El repositorio incluye uno de **prueba, con datos falsos**; si lo borras, se crea uno vacío la primera vez que alguien entra. No hay que importar nada.

- **Proyectos que leen datos de verdad** (logins, listados, citas, etc.): usan esa base. Según la última revisión son aprende-uml, cinestarlight, american-airline, burgerweb, cinepolis, clinica, donbeto1, librosmarcianin, salonangel, stamp-lamp, sunflower, technologystore, thebestshave, tinker-cars y todoticket.
- **Proyectos de demostración**: sus formularios funcionan y muestran su mensaje, pero los datos se descartan. No usan base de datos.
- `dsw_db.php` es el módulo de conexión y `dsw_config.php` la configuración compartida.
- `dsw_semilla.sql` sirve para cargar datos iniciales (productos de Technology Store, acceso de The Best Shave, categorías de Aprende UML y películas de Libros Marcianin). Tiene ejemplos comentados: quita los `--`, pon tus datos, sube el archivo y se aplica solo.

### Primer uso de Cinépolis

La base de prueba ya trae películas de ejemplo y un usuario administrador con contraseña falsa y pública. En tu propio sitio, borra la base de `dsw_data/`, **regístrate tú primero** con el usuario `P4NCHOG4MES` y usa una contraseña nueva: solo ese usuario entra al panel de administración.

## Estructura

```
Software/
├── index.html            Portal principal
├── style.css, main.js    Estilos y lógica del portal
├── .htaccess             Compresión, caché y bloqueo de archivos .sql y .sqlite
├── dsw_config.php        Configuración compartida
├── dsw_db.php            Base de datos interna (SQLite)
├── dsw_prueba.php        Prueba del servidor (borrar en producción)
├── dsw_semilla.sql       Datos iniciales opcionales
├── dsw_data/             Base SQLite (el repositorio trae una de prueba con datos falsos)
└── proyecto-*/           Un sitio por carpeta
```

## Seguridad: leer antes de publicarlo

Es un proyecto educativo y tiene límites que debes conocer:

- Los inicios de sesión de varios proyectos guardan las contraseñas **sin cifrar**. No uses contraseñas reales.
- Los formularios de pago **no cobran nada** y no deben recibir datos de tarjeta reales.
- La base incluida en el repositorio es solo de prueba: no guardes ahí datos reales. Si publicas tu propio sitio, usa una base nueva.
- Nunca subas a GitHub un `dsw_config.php` con contraseñas reales.

## Problemas comunes

| Problema | Qué hacer |
|---|---|
| `dsw_prueba.php` dice FALLA | Activa `pdo_sqlite` y da permiso de escritura a `dsw_data/` |
| Un enlace da "Not Found" en el hosting | Los hostings Linux distinguen mayúsculas: revisa que el nombre coincida exacto |
| No aparece una imagen o un video | Revisa que el archivo esté en su carpeta y que el nombre coincida exacto |
| La página se ve rara en celular | Abre un issue con captura y el nombre del proyecto |

## Autoría

Sitio original desarrollado por el equipo 403 (10.ª generación). Restaurado y actualizado en 2026 por Victor Jaimes (**P4NCHOG4MES**). Cada proyecto es obra de sus estudiantes autores.
