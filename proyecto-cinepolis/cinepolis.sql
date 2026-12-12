-- ============================================================
--  Base de datos recreada: cinepolis
--  Reconstruida a partir del código PHP del proyecto
--  (bd.php / conexion.php => BD "cinepolis", usuario root, sin contraseña)
--  Importar en phpMyAdmin o con:  mysql -u root < cinepolis.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS `cinepolis`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `cinepolis`;

SET NAMES utf8mb4;

-- ------------------------------------------------------------
-- Tabla: usuarios   (login_usuario.php, registro_usuario.php)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `id`              INT(11)      NOT NULL AUTO_INCREMENT,
  `nombre_completo` VARCHAR(150) NOT NULL,
  `correo`          VARCHAR(150) NOT NULL,
  `nombre_usuario`  VARCHAR(80)  NOT NULL,
  `contrasena`      VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_correo` (`correo`),
  UNIQUE KEY `uq_usuario` (`nombre_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- verificacion.php solo deja entrar al panel admin al usuario "P4NCHOG4MES".
-- OJO: la contraseña es un valor de ejemplo, cámbiala (el código la compara en texto plano).
INSERT INTO `usuarios` (`nombre_completo`, `correo`, `nombre_usuario`, `contrasena`) VALUES
('Administrador', 'admin@cinepolis.com', 'P4NCHOG4MES', 'admin1234');

-- ------------------------------------------------------------
-- Tabla: películas   (nombre con tilde, tal como lo usa el código)
-- peliculas.php, detalle_pelicula.php, peliculasadmin.php, index.php
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `películas`;
CREATE TABLE `películas` (
  `id`           INT(11)       NOT NULL AUTO_INCREMENT,
  `nombre`       VARCHAR(150)  NOT NULL,
  `sinopsis`     TEXT          NULL,
  `categoria_id` VARCHAR(100)  NOT NULL,   -- se llena desde un input de texto, no es FK
  `imagen`       VARCHAR(255)  NOT NULL DEFAULT 'imagen.jpg',
  `fecha`        DATE          NOT NULL,
  `hora`         TIME          NOT NULL,
  `precio`       DECIMAL(8,2)  NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Las imágenes son las 15 que existen en la carpeta /img del proyecto.
-- Los títulos salen de las carátulas; sinopsis, categoría, fecha, hora y precio
-- son datos de ejemplo (los originales no estaban en el código).
INSERT INTO `películas` (`id`, `nombre`, `sinopsis`, `categoria_id`, `imagen`, `fecha`, `hora`, `precio`) VALUES
(1,  'Oppenheimer',
     'La historia del físico J. Robert Oppenheimer y el desarrollo de la bomba atómica durante la Segunda Guerra Mundial.',
     'Drama', '1693322241_oppenheimer-2885987 (2).jpg', '2023-09-15', '19:00:00', 5.50),
(2,  'Blue Beetle',
     'Un joven recibe un antiguo artefacto alienígena que le otorga una armadura con poderes extraordinarios.',
     'Acción', '1693322411_003_m (2).jpg', '2023-09-15', '17:30:00', 5.00),
(3,  'El Exorcista del Papa',
     'Un sacerdote exorcista investiga la posesión de un niño y destapa un secreto que el Vaticano ha ocultado durante siglos.',
     'Terror', '1693322552_exorcista-papa-3005606 (2).jpg', '2023-09-16', '21:00:00', 5.00),
(4,  'Spider-Man: A través del Spider-Verso',
     'Miles Morales viaja por el multiverso y se enfrenta a una sociedad de Spider-People.',
     'Animación', '1693323148_42305-115953-20230531033258 (2).jpg', '2023-09-16', '15:00:00', 4.50),
(5,  'Megalodón 2',
     'Un equipo de buzos se enfrenta a criaturas gigantes del océano en una misión de rescate submarina.',
     'Acción', '1693323282_keyart_megalodon (2).jpg', '2023-09-17', '18:30:00', 5.00),
(6,  'Tortugas Ninja: Caos mutante',
     'Las cuatro tortugas adolescentes intentan ser aceptadas por los humanos mientras enfrentan a una banda de mutantes.',
     'Animación', '1693323443_2-d (2).jpg', '2023-09-17', '14:00:00', 4.50),
(7,  'Bohemian Rhapsody',
     'La historia de Freddie Mercury y el ascenso de la banda Queen hasta su legendaria actuación en Live Aid.',
     'Biografía', '1693323539_1518397 (2).jpg', '2023-09-18', '20:00:00', 4.00),
(8,  'Terrifier 2',
     'Art el Payaso regresa para aterrorizar a una joven y a su hermano en la noche de Halloween.',
     'Terror', '1693323613_2297863 (2).jpg', '2023-09-18', '22:00:00', 5.00),
(9,  'Rápidos y Furiosos X',
     'Dom Toretto y su familia enfrentan al enemigo más peligroso que han tenido, surgido de su pasado.',
     'Acción', '1693323795_41958-723264-20230519041114 (2).jpg', '2023-09-19', '19:30:00', 5.00),
(10, 'La Monja 2',
     'En 1956, un sacerdote es asesinado y una monja con vínculos con el mal debe enfrentarse a una fuerza demoníaca.',
     'Terror', '1693323935_jc0t2q2bq2r4Vhdcf9suEpoJxN7 (2).jpg', '2023-09-19', '21:30:00', 5.00),
(11, 'Barbie',
     'Barbie y Ken viven en Barbieland hasta que una crisis existencial los lleva al mundo real.',
     'Comedia', '1693341671_5479684 (2).jpg', '2023-09-20', '16:00:00', 5.00),
(12, 'Una Voz Silenciosa',
     'Un joven arrepentido de haber acosado a una compañera sorda busca redimirse y reconectar con ella.',
     'Anime', '1693874524_wIN7wlxyZTxqkstDodMUS9ABel8 (2).jpg', '2023-09-20', '18:00:00', 4.00),
(13, 'A dos metros de ti',
     'Dos adolescentes con fibrosis quística deben mantenerse a distancia, pero se enamoran.',
     'Romance', '1693940515_unnamed.jpg', '2023-09-21', '17:00:00', 4.00),
(14, 'Yo antes de ti',
     'Una joven cuidadora y un hombre tetrapléjico cambian la vida del otro de forma inesperada.',
     'Romance', '1694468106_20d5708d15616c1cacb57351d47118756a5abd3037583b62b8ebe44525ae54d9._RI_TTW_.jpg', '2023-09-21', '19:00:00', 4.00),
(15, 'Annabelle',
     'Una muñeca poseída aterroriza a una familia y desata una cadena de sucesos sobrenaturales.',
     'Terror', '1694468459_002_m.jpg', '2023-09-22', '21:00:00', 4.50);

ALTER TABLE `películas` AUTO_INCREMENT = 16;

-- ------------------------------------------------------------
-- Tabla: reserva   (reservas.php)
-- Se busca por nombre_pelicula (no por id) y numero_asiento va de 1 a 40.
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `reserva`;
CREATE TABLE `reserva` (
  `id`              INT(11)      NOT NULL AUTO_INCREMENT,
  `nombre_pelicula` VARCHAR(150) NOT NULL,
  `nombre_reserva`  VARCHAR(150) NOT NULL,
  `numero_asiento`  INT(11)      NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pelicula` (`nombre_pelicula`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Reservas de ejemplo (puedes borrarlas).
INSERT INTO `reserva` (`nombre_pelicula`, `nombre_reserva`, `numero_asiento`) VALUES
('Oppenheimer', 'Cliente de prueba', 5),
('Oppenheimer', 'Cliente de prueba', 6);
