-- Создание базы данных (если необходимо)
CREATE DATABASE IF NOT EXISTS real_estate;
USE real_estate;

-- Создание таблицы для объявлений с ценой
CREATE TABLE IF NOT EXISTS advertisements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Вставка тестовых данных
INSERT INTO advertisements (name, description, price, image) VALUES
('Квартира в центре', 'Просторная 3-комнатная квартира в центре города', 15000000.00, 'property1.JPG'),
('Загородный дом', 'Современный дом с участком 10 соток', 25000000.00, 'property2.JPG'),
('Студия у метро', 'Уютная студия в 5 минутах от метро', 8000000.00, 'property3.WEBP'),
('Двухкомнатная квартира', 'Светлая квартира с ремонтом', 12000000.00, 'property4.jpg'),
('Пентхаус', 'Роскошный пентхаус с панорамным видом', 35000000.00, 'property5.webp'),
('Коттедж', 'Загородный коттедж с бассейном', 28000000.00, 'property6.jpg');
