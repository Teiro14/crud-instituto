-- Solo para tu Docker local, ejecutado como root en phpMyAdmin.
-- En el hosting la base de datos y el usuario se crean desde el panel.
CREATE DATABASE IF NOT EXISTS instituto CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE USER IF NOT EXISTS 'Manuel'@'%' IDENTIFIED BY 'abc123.';
GRANT ALL PRIVILEGES ON instituto.* TO 'Manuel'@'%';
FLUSH PRIVILEGES;
