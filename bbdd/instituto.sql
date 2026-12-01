-- ============================================================
-- Base de datos "instituto": cursos (maestra) y asignaturas (detalle)
-- Selecciona antes la base de datos en phpMyAdmin y luego importa este archivo.
-- (En local créala primero con crear_bd_local.sql)
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS asignaturas;
DROP TABLE IF EXISTS cursos;
DROP TABLE IF EXISTS accounts;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Tabla maestra: cursos
-- ------------------------------------------------------------
CREATE TABLE cursos (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    turno ENUM('Mañana', 'Tarde') NOT NULL DEFAULT 'Mañana'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO cursos (id, nombre, descripcion, turno) VALUES
(1, '1º DAW', 'Primer curso de Desarrollo de Aplicaciones Web', 'Mañana'),
(2, '2º DAW', 'Segundo curso de Desarrollo de Aplicaciones Web', 'Mañana'),
(3, '1º ASIR', 'Primer curso de Administración de Sistemas Informáticos en Red', 'Tarde'),
(4, '1º SMR', 'Primer curso de Sistemas Microinformáticos y Redes', 'Tarde');

-- ------------------------------------------------------------
-- Tabla de detalle: asignaturas
-- curso_id es la clave foránea que apunta a cursos.id
-- Si se borra un curso, se borran sus asignaturas (ON DELETE CASCADE)
-- En imagen solo se guarda la ruta del archivo
-- ------------------------------------------------------------
CREATE TABLE asignaturas (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    curso_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    profesor VARCHAR(100) NOT NULL,
    horas INT NOT NULL,
    imagen VARCHAR(255) NULL,
    CONSTRAINT fk_asignaturas_cursos
        FOREIGN KEY (curso_id) REFERENCES cursos(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO asignaturas (curso_id, nombre, profesor, horas, imagen) VALUES
(1, 'Programación', 'Laura Pérez', 240, 'uploads/prog.png'),
(1, 'Bases de Datos', 'Andrés Gómez', 187, 'uploads/bd.png'),
(1, 'Lenguajes de Marcas', 'Carmen Díaz', 133, 'uploads/lm.png'),
(2, 'Desarrollo Web en Entorno Servidor', 'Pablo Rivas', 160, 'uploads/dwes.png'),
(2, 'Despliegue de Aplicaciones Web', 'Marta Losada', 88, 'uploads/daw.png'),
(2, 'Diseño de Interfaces Web', 'Iván Novoa', 140, 'uploads/diw.png'),
(3, 'Implantación de Sistemas Operativos', 'Rosa Fernández', 213, 'uploads/iso.png'),
(3, 'Planificación y Administración de Redes', 'Jorge Castro', 213, 'uploads/par.png');

-- ------------------------------------------------------------
-- Usuarios de la aplicación (contraseña cifrada con password_hash)
-- admin / abc123.
-- ------------------------------------------------------------
CREATE TABLE accounts (
    user VARCHAR(50) NOT NULL PRIMARY KEY,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO accounts (user, password) VALUES
('admin', '$2y$10$kvwY7RNBIfmuutH17qy3we2ywsL.Q9Qm5pq6MYZmZuyduQneOVG1O');
