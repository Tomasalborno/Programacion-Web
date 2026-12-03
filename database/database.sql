-- ============================================================
-- Stranger Things - Segundo Parcial Programación Web II
-- Estructura de tablas y registros de prueba (MySQL / MariaDB)
--
-- XAMPP: importar desde phpMyAdmin (crea la base automáticamente).
-- InfinityFree: crear la base desde el panel, seleccionarla en phpMyAdmin,
--               borrar las 2 líneas de CREATE DATABASE / USE y luego importar.
--
-- Usuario admin de prueba:  admin  /  Admin123!
-- ============================================================

CREATE DATABASE IF NOT EXISTS stranger_things
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE stranger_things;

DROP TABLE IF EXISTS personajes;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre_usuario VARCHAR(50)  NOT NULL,
    email          VARCHAR(100) NOT NULL,
    clave_hash     VARCHAR(255) NOT NULL,
    rol            ENUM('admin', 'usuario') NOT NULL DEFAULT 'usuario',
    creado_en      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_nombre (nombre_usuario),
    UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE personajes (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(80)  NOT NULL,
    actor       VARCHAR(80)  NOT NULL,
    rol         ENUM('principal', 'protagonista', 'aliado', 'antagonista') NOT NULL,
    descripcion TEXT         NOT NULL,
    imagen      VARCHAR(150) NOT NULL,
    alt         VARCHAR(150) NOT NULL,
    creado_en   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_personajes_nombre (nombre),
    KEY idx_personajes_rol (rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO usuarios (nombre_usuario, email, clave_hash, rol) VALUES
    ('admin', 'admin@strangerthings.local', '$2y$10$Wb4O6o5KoJn3sXVuyApVuuV/RbmjEQKnEaUSQbFxHg67QxfEEE3JO', 'admin');

INSERT INTO personajes (nombre, actor, rol, descripcion, imagen, alt) VALUES
    ('Once', 'Millie Bobby Brown', 'principal', 'Protagonista principal de la serie y parte central de la trama.', 'img/personajes/Once.png', 'Once'),
    ('Billy Hargrove', 'Dacre Montgomery', 'antagonista', 'Hermano de Max en la serie y un antagonista destacable.', 'img/personajes/Billy.png', 'Billy Hargrove'),
    ('Eddie Munson', 'Joseph Quinn', 'aliado', 'Amigo de los protagonistas y partícipe del combate contra el otro lado.', 'img/personajes/Eddie.png', 'Eddie Munson'),
    ('Vecna', 'Jamie Campbell Bower', 'antagonista', 'Principal antagonista de las últimas temporadas y uno de los mayores peligros provenientes del Mundo del Revés.', 'img/personajes/Vecna1.png', 'Vecna'),
    ('Max', 'Sadie Sink', 'protagonista', 'Amiga del grupo principal, destacada por su personalidad independiente y por su papel central en los acontecimientos de la cuarta temporada.', 'img/personajes/Max.png', 'Max'),
    ('Steve Harrington', 'Joe Keery', 'protagonista', 'Protagonista de la serie y amigo de los protagonistas principales.', 'img/personajes/Steve1.jpg', 'Steve Harrington'),
    ('Dustin Henderson', 'Gaten Matarazzo', 'protagonista', 'Protagonista, genio del grupo y principal amigo de Eddie.', 'img/personajes/Dustin1.png', 'Dustin Henderson'),
    ('Will Byers', 'Noah Schnapp', 'protagonista', 'Protagonista, corazón del grupo y parte principal de la trama.', 'img/personajes/Will.png', 'Will Byers'),
    ('Mike Wheeler', 'Finn Wolfhard', 'protagonista', 'Protagonista, líder del grupo y novio de Once.', 'img/personajes/Mike.png', 'Mike Wheeler'),
    ('Jim Hopper', 'David Harbour', 'aliado', 'Policía del pueblo y padre adoptivo de Once.', 'img/personajes/Hopper.png', 'Jim Hopper'),
    ('Nancy Wheeler', 'Natalia Dyer', 'aliado', 'Hermana de Mike, amiga del grupo y a veces niñera.', 'img/personajes/Nancy1.png', 'Nancy Wheeler'),
    ('Robin Buckley', 'Maya Hawke', 'aliado', 'Amiga inseparable de Steve Harrington, conocida por su inteligencia y sentido del humor.', 'img/personajes/Robin.png', 'Robin Buckley'),
    ('Martin Brenner', 'Matthew Modine', 'antagonista', 'Científico responsable de los experimentos realizados sobre Once y otros niños con habilidades especiales.', 'img/personajes/Martin.png', 'Martin Brenner'),
    ('Jonathan Byers', 'Charlie Heaton', 'aliado', 'Hermano de Will, fotógrafo y novio de Nancy.', 'img/personajes/Jonathan.png', 'Jonathan Byers'),
    ('Lucas Sinclair', 'Caleb McLaughlin', 'protagonista', 'Protagonista, deportista jugador de básquet y novio de Max.', 'img/personajes/Lucas1.png', 'Lucas Sinclair'),
    ('Joyce Byers', 'Winona Ryder', 'aliado', 'Mamá de Will, Jonathan y mamá adoptiva de Once.', 'img/personajes/Joyce.png', 'Joyce Byers');
