CREATE DATABASE IF NOT EXISTS UO302531_DB
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE UO302531_DB;

-- Tabla Usuarios modificada: id_usuario es INT AUTO_INCREMENT
CREATE TABLE Usuarios (
    id_usuario INT AUTO_INCREMENT NOT NULL,
    profesion VARCHAR(100),
    edad INT,
    genero VARCHAR(50),
    pericia_informatica INT CHECK (pericia_informatica BETWEEN 0 AND 10),
    PRIMARY KEY (id_usuario)
) ENGINE=InnoDB;

-- Tabla ResultadosPrueba modificada: id_usuario ahora es INT
CREATE TABLE ResultadosPrueba (
    id_prueba INT AUTO_INCREMENT NOT NULL,
    id_usuario INT NOT NULL, 
    dispositivo ENUM('ordenador', 'tableta', 'telefono') NOT NULL,
    tiempo_segundos INT,
    completado BOOLEAN,
    propuestas_mejora TEXT,
    valoracion INT CHECK (valoracion BETWEEN 0 AND 10),
    
    PRIMARY KEY (id_prueba),
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE Respuestas (
    id_respuesta INT AUTO_INCREMENT NOT NULL,
    id_prueba INT NOT NULL,
    numero_pregunta INT NOT NULL,
    respuesta_texto TEXT,
    
    PRIMARY KEY (id_respuesta),
    FOREIGN KEY (id_prueba) REFERENCES ResultadosPrueba(id_prueba)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE Observaciones (
    id_observacion INT AUTO_INCREMENT NOT NULL,
    id_prueba INT NOT NULL,
    comentarios_facilitador TEXT,
    
    PRIMARY KEY (id_observacion),
    
    FOREIGN KEY (id_prueba) REFERENCES ResultadosPrueba(id_prueba)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE USER IF NOT EXISTS 'DBUSER2025'@'localhost' IDENTIFIED BY 'DBPSWD2025';
GRANT ALL PRIVILEGES ON UO302531_DB.* TO 'DBUSER2025'@'localhost';
FLUSH PRIVILEGES;