-- =========================================
-- Base de datos: tienda_google
-- Impórtalo en phpMyAdmin (pestaña "Importar")
-- =========================================

CREATE DATABASE IF NOT EXISTS tienda_google CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda_google;

-- Tabla de categorías
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    slug VARCHAR(50) NOT NULL UNIQUE
);

-- Tabla de productos
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    descripcion_corta VARCHAR(255) NOT NULL,
    descripcion_larga TEXT NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 10,
    imagen VARCHAR(255) NOT NULL,
    destacado TINYINT(1) NOT NULL DEFAULT 0,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- Datos de ejemplo: categorías
INSERT INTO categorias (nombre, slug) VALUES
('Teléfonos', 'telefonos'),
('Portátiles', 'portatiles'),
('Auriculares', 'auriculares'),
('Relojes', 'relojes'),
('Altavoces', 'altavoces');

-- Datos de ejemplo: productos (nombres/imágenes genéricos, edítalos como quieras)
INSERT INTO productos (categoria_id, nombre, descripcion_corta, descripcion_larga, precio, stock, imagen, destacado) VALUES
(1, 'Google Pixel 11 Pro', 'Cámara pro y pantalla OLED de 6.3"', 'El Phonex 9 cuenta con un procesador de última generación, cámara triple con modo nocturno avanzado, pantalla OLED de 6.3 pulgadas a 120Hz y batería para todo el día.', 699.00, 25, 'img/2.Google_Pixel_11_Pro.png', 1),
(3, 'Pixel Buds Pro 2', 'El tope de gama, mayor cancelación de ruido y más sonido', 'Versión Pro con 12GB de RAM, zoom óptico de 5x, resistencia al agua IP68 y carga rápida de 45W.', 899.00, 15, 'img/4.Pixel Buds Pro 2.png', 1),
(1, 'Google Pixel 11', 'Ultraligero, 14 horas de batería', 'Portátil ultradelgado de 14 pulgadas, chip de bajo consumo, 16GB RAM y hasta 14 horas de autonomía real.', 1099.00, 10, 'img/3.Google Pixel 11.png', 1),
(2, 'Nest cam exterior', 'Potencia seguridad del hogar', 'Tarjeta gráfica dedicada y 32GB de RAM para edición de video y diseño.', 1699.00, 8, 'img/9.Nest cam exterior.png', 0),
(3, 'Pixel Buds 2a', 'Cancelación activa de ruido', 'Auriculares inalámbricos con cancelación activa de ruido, ecualizador personalizable y estuche con carga inalámbrica.', 129.00, 40, 'img/5.Pixel Buds 2a.png', 1),
(4, 'Google Fitbit Air', 'Monitoreo de salud 24/7', 'Reloj inteligente con GPS, medición de oxígeno en sangre, más de 40 modos deportivos y batería de 5 días.', 249.00, 20, 'img/7.Google Fitbit Air.png', 0),
(5, 'Google Home Speaker', 'Altavoz inteligente para el hogar', 'Altavoz compacto con asistente de voz integrado, sonido 360° y control de dispositivos del hogar inteligente.', 79.00, 35, 'img/8.Google Home Speaker.png', 0),
(4, 'Google Pixel Watch 5', 'La gama media con cámara de gama alta', 'Todo lo bueno del Phonex 9 en un cuerpo más accesible, con la misma cámara principal y diseño en policarbonato reciclado.', 499.00, 30, 'img/6.Google Pixel Watch 5.png', 0);
