
CREATE DATABASE IF NOT EXISTS UO302531_DB
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE UO302531_DB;

CREATE TABLE Usuarios (
    id_usuario VARCHAR(50) NOT NULL,
    profesion VARCHAR(100),
    edad INT,
    genero VARCHAR(50),
    pericia_informatica INT CHECK (pericia_informatica BETWEEN 0 AND 10),
    PRIMARY KEY (id_usuario)
) ENGINE=InnoDB;

CREATE TABLE ResultadosPrueba (
    id_prueba INT AUTO_INCREMENT NOT NULL,
    id_usuario VARCHAR(50) NOT NULL,
    dispositivo ENUM('ordenador', 'tableta', 'telefono') NOT NULL,
    tiempo_segundos INT,
    completado BOOLEAN,
    
    respuesta_1 TEXT,
    respuesta_2 TEXT,
    respuesta_3 TEXT,
    respuesta_4 TEXT,
    respuesta_5 TEXT,
    respuesta_6 TEXT,
    respuesta_7 TEXT,
    respuesta_8 TEXT,
    respuesta_9 TEXT,
    respuesta_10 TEXT,

    propuestas_mejora TEXT,
    valoracion INT CHECK (valoracion BETWEEN 0 AND 10),
    
    PRIMARY KEY (id_prueba),
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE Observaciones (
    id_observacion INT AUTO_INCREMENT NOT NULL,
    id_prueba INT NOT NULL,
    id_usuario VARCHAR(50) NOT NULL,
    comentarios_facilitador TEXT,
    PRIMARY KEY (id_observacion),
    FOREIGN KEY (id_prueba) REFERENCES ResultadosPrueba(id_prueba)
        ON DELETE CASCADE,
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario)
        ON DELETE CASCADE
) ENGINE=InnoDB;

GRANT ALL PRIVILEGES ON UOXXXXXX_DB.* TO 'DBUSER2025'@'localhost';
FLUSH PRIVILEGES;