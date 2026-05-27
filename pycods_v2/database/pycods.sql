CREATE DATABASE IF NOT EXISTS pycods;
USE pycods;

CREATE TABLE IF NOT EXISTS usuarios(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    rol ENUM('admin','docente','estudiante','invitado') DEFAULT 'estudiante',
    avatar VARCHAR(255),
    nivel INT DEFAULT 1,
    xp INT DEFAULT 0,
    monedas INT DEFAULT 0,
    vidas INT DEFAULT 5,
    racha INT DEFAULT 0,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS ejercicios(
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255),
    descripcion TEXT,
    ejemplo TEXT,
    respuesta_correcta TEXT,
    xp INT DEFAULT 10,
    nivel INT DEFAULT 1
);

CREATE TABLE IF NOT EXISTS progreso(
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    ejercicio_id INT,
    completado BOOLEAN DEFAULT 0,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY(ejercicio_id) REFERENCES ejercicios(id)
);

CREATE TABLE IF NOT EXISTS logros(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    descripcion TEXT,
    icono VARCHAR(255),
    recompensa_xp INT DEFAULT 20
);

CREATE TABLE IF NOT EXISTS recompensas(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    descripcion TEXT,
    monedas INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS monstruos(
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    ojos VARCHAR(100),
    boca VARCHAR(100),
    color VARCHAR(100),
    accesorio VARCHAR(100),
    FOREIGN KEY(usuario_id) REFERENCES usuarios(id)
);

CREATE TABLE IF NOT EXISTS usuario_logros(
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    logro_id INT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY(logro_id) REFERENCES logros(id)
);

CREATE TABLE IF NOT EXISTS usuario_recompensas(
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    recompensa_id INT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY(recompensa_id) REFERENCES recompensas(id)
);

-- Ejercicios base
INSERT IGNORE INTO ejercicios(id, titulo, descripcion, xp, nivel) VALUES
(1,  'Variables en Python',          'Aprende a almacenar datos',              10, 1),
(2,  'Condicionales en Python',      'Aprende if y else',                      10, 1),
(3,  'Bucles en Python',             'Aprende for y while',                    15, 1),
(4,  'Arrastrar código',             'Ordena los bloques de código',           15, 1),
(5,  'Ordena variables',             'Arrastra y ordena bloques de variables', 20, 1),
(6,  'Bucle while',                  'Aprende a usar el bucle while',          15, 1),
(7,  'Bucle for con lista',          'Recorre elementos de una lista con for', 20, 1),
(8,  'Tipos de datos',               'Conoce los tipos de datos en Python',    10, 1),
(9,  'Operaciones con variables',    'Suma, resta y combina variables',        15, 1),
(10, 'elif - múltiples condiciones', 'Evalúa más de dos posibilidades',        10, 1),
(11, 'Condiciones con and/or',       'Combina condiciones en una sola',        15, 1),
(12, 'Ordena condicional',           'Arrastra y ordena bloques de if/else',   20, 1),
(13, 'Ordena bucle',                 'Arrastra y ordena bloques de bucle',     25, 1);

-- Logros
INSERT IGNORE INTO logros(id, nombre, descripcion, icono, recompensa_xp) VALUES
(1, 'Primer paso',  'Completa tu primer ejercicio',  '🎯', 20),
(2, 'Aprendiz',     'Completa 3 ejercicios',          '📚', 30),
(3, 'Estudiante',   'Completa 5 ejercicios',          '🎓', 50),
(4, 'Experto',      'Completa todos los ejercicios',  '🏆', 100);

-- Recompensas
INSERT IGNORE INTO recompensas(id, nombre, descripcion, monedas) VALUES
(1, 'Monedas básicas',  'Por completar tu primer ejercicio',  10),
(2, 'Monedas extra',    'Por completar 3 ejercicios',         25),
(3, 'Bolsa de monedas', 'Por completar 5 ejercicios',         50),
(4, 'Tesoro',           'Por completar todos los ejercicios', 150);

-- Usuario demo (contraseña: password)
INSERT IGNORE INTO usuarios(nombre, email, password, xp, monedas, vidas, racha)
VALUES('Samuel','samuel@test.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 65, 120, 5, 3);