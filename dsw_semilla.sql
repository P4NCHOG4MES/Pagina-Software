-- ======================================================================
--  DATOS INICIALES (opcional). Este archivo se ejecuta solo, una vez,
--  cada vez que su contenido cambia (al subirlo editado).
--
--  Úsalo para cargar los pocos datos que los proyectos solo LEEN.
--  Quita los "--" del ejemplo que necesites, cámbialo por tus datos,
--  y súbelo de nuevo. Usa siempre INSERT OR IGNORE para no duplicar.
--  Cada sentencia debe terminar en ; al final de la línea.
-- ======================================================================

-- Technology Store: el id debe coincidir con la carpeta de fotos img/productos/<id>/
-- INSERT OR IGNORE INTO `technologystore_productos` (`id`,`nombre`,`descripcion`,`precio`,`descuento`,`categoria`,`seccion`,`activo`) VALUES (2,'Nombre del producto','Descripción','499.99','0','laptops','destacados','1');

-- The Best Shave: el sitio no tiene registro; el acceso se crea así:
-- INSERT OR IGNORE INTO `thebestshave_usuarios` (`correo`,`consena`) VALUES ('correo@ejemplo.com','la_clave');

-- Aprende UML: categorías para los formularios de libros y publicaciones
-- INSERT OR IGNORE INTO `aprende_uml_categoria` (`categoria`) VALUES ('Diagramas');

-- Libros Marcianin: películas
-- INSERT OR IGNORE INTO `librosmarcianin_películas` (`nombre`,`imagen`,`precio`) VALUES ('Título','imagen.jpg','5.00');
