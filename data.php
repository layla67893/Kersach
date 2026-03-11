<?php
$servername = "localhost";
$username = "maks"; // Замените на ваши данные
$password = "maks"; // Замените на ваш пароль
$dbname = "praktik"; // Замените на вашу базу данных

// Создание подключения
$conn = new mysqli($servername, $username, $password, $dbname);

// Проверка подключения
if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

// SQL-запрос для получения данных из таблицы object с изображениями
$sql = "SELECT o.*, (
    SELECT i.imagepath 
    FROM images i 
    WHERE i.propertyid = o.id 
    LIMIT 1
) as imagepath 
FROM object o 
ORDER BY o.createdat DESC";
$result = $conn->query($sql);

// Закрытие соединения
$conn->close();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Продажа недвижимости</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <header>
        <div class="container">
            <img src="logo.png" alt="Логотип компании" class="logo">
            <h1>Недвижимость на продажу</h1>
            <nav>
                <ul>
                    <li><a href="data.php">Главная</a></li>
                    <li><a href="admin.php">Админка</a></li>
                    <li><a href="about.html">О нас</a></li>
                    <li><a href="contact.html">Контакты</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="home">
        <div class="container">
            <h2>Наши объекты</h2>
            <div class="property-list">
                <?php
                if ($result->num_rows > 0) {
                    // Выводим данные для каждого объекта
                    while ($row = $result->fetch_assoc()) {
                        // Форматируем цену
                        $formatted_price = number_format($row["price"], 0, ',', ' ');
                        
                        // Получаем первое изображение или используем заглушку
                        $image_name = isset($row["imagepath"]) ? $row["imagepath"] : 'property1.JPG';
                        
                        // Генерируем карточку для каждого объекта
                        echo "
                            <div class='property-card'>
                                <img src='photo/" . htmlspecialchars($image_name) . "' alt='" . htmlspecialchars($row["title"]) . "' class='property-img' onclick=\"showImageGallery('" . htmlspecialchars($image_name) . "', ['" . htmlspecialchars($image_name) . "'])\">
                                <h3>" . htmlspecialchars($row["title"]) . "</h3>
                                <p>" . htmlspecialchars($row["description"]) . "</p>
                                <p><strong>Адрес:</strong> " . htmlspecialchars($row["address"]) . "</p>
                                <p class='price'><strong>Цена: " . $formatted_price . " руб.</strong></p>
                                <p><strong>Статус:</strong> " . htmlspecialchars($row["status"]) . "</p>
                                <button class='btn' onclick=\"showDetails('" . htmlspecialchars($row["title"]) . "', '" . $formatted_price . " руб.', '" . htmlspecialchars($row["description"]) . "', 55.751244, 37.618423)\">Подробнее</button>
                                <button class='btn favorite-button' data-property-name='" . htmlspecialchars($row["title"]) . "' onclick=\"addToFavorites('" . htmlspecialchars($row["title"]) . "', this)\">Добавить в избранное</button>
                            </div>
                        ";
                    }
                } else {
                    echo "<p>Нет доступных объектов</p>";
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Модальное окно для скролинга изображений -->
    <div id="imageModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeImageModal()">&times;</span>
            <div id="imageGallery">
                <img id="modalImage" src="" alt="Изображение недвижимости">
            </div>
        </div>
    </div>

    <!-- Модальное окно для подробной информации -->
    <div id="detailsModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeDetailsModal()">&times;</span>
            <h2 id="propertyName"></h2>
            <p><strong>Цена:</strong> <span id="propertyPrice"></span></p>
            <p><strong>Характеристики:</strong> <span id="propertyDetails"></span></p>

            <!-- Секция для отзывов -->
            <div id="propertyReviews">
                <h3>Отзывы:</h3>
                <ul id="reviewsList">
                    <!-- Отзывы будут отображаться здесь -->
                </ul>
                <textarea id="newReview" placeholder="Оставьте свой отзыв..." rows="4"></textarea>
                <button onclick="submitReview()">Отправить отзыв</button>
            </div>

            <!-- Интерактивная карта -->
            <div id="propertyMap"></div>
        </div>
    </div>

    <footer>
        <div class="container">
            <img src="logo.png" alt="Логотип компании" class="logo">
            <p>&copy; 2025 Недвижимость. Все права защищены.</p>
        </div>
    </footer>

    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&callback=initMap" async defer></script>
    <script src="code.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>