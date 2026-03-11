<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель управления объявлениями</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .form-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .ad-item {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .ad-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
        }
        .ad-info {
            flex: 1;
        }
        .ad-actions {
            display: flex;
            gap: 10px;
        }
        .btn-edit {
            background-color: #ffc107;
            border-color: #ffc107;
        }
        .btn-delete {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover {
            color: black;
        }
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            margin-top: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <img src="logo.png" alt="Логотип компании" class="logo">
            <h1>Панель управления</h1>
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

    <main class="admin-container">
        <h2>Управление объявлениями</h2>

        <!-- Форма добавления нового объявления -->
        <section class="form-section">
            <h3>Добавить новое объявление</h3>
            <form id="addAdForm">
                <div class="mb-3">
                    <label for="adTitle" class="form-label">Название объекта</label>
                    <input type="text" class="form-control" id="adTitle" required>
                </div>
                <div class="mb-3">
                    <label for="adAddress" class="form-label">Адрес</label>
                    <input type="text" class="form-control" id="adAddress" required>
                </div>
                <div class="mb-3">
                    <label for="adDescription" class="form-label">Описание</label>
                    <textarea class="form-control" id="adDescription" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="adPrice" class="form-label">Цена (руб.)</label>
                    <input type="number" class="form-control" id="adPrice" step="0.01" required>
                </div>
                <div class="mb-3">
                    <label for="adStatus" class="form-label">Статус</label>
                    <select class="form-control" id="adStatus" required>
                        <option value="Доступен">Доступен</option>
                        <option value="Продан">Продан</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="adImage" class="form-label">Фото</label>
                    <input type="file" class="form-control" id="adImage" accept="image/*" required>
                    <img id="imagePreview" class="preview-image" style="display: none;">
                </div>
                <button type="submit" class="btn btn-primary">Добавить объявление</button>
            </form>
        </section>

        <!-- Список существующих объявлений -->
        <section>
            <h3>Существующие объявления</h3>
            <div id="adsList">
                <!-- Объявления будут загружены здесь -->
            </div>
        </section>
    </main>

    <!-- Модальное окно редактирования -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h3>Редактировать объявление</h3>
            <form id="editAdForm">
                <input type="hidden" id="editAdId">
                <div class="mb-3">
                    <label for="editAdTitle" class="form-label">Название объекта</label>
                    <input type="text" class="form-control" id="editAdTitle" required>
                </div>
                <div class="mb-3">
                    <label for="editAdAddress" class="form-label">Адрес</label>
                    <input type="text" class="form-control" id="editAdAddress" required>
                </div>
                <div class="mb-3">
                    <label for="editAdDescription" class="form-label">Описание</label>
                    <textarea class="form-control" id="editAdDescription" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="editAdPrice" class="form-label">Цена (руб.)</label>
                    <input type="number" class="form-control" id="editAdPrice" step="0.01" required>
                </div>
                <div class="mb-3">
                    <label for="editAdStatus" class="form-label">Статус</label>
                    <select class="form-control" id="editAdStatus" required>
                        <option value="Доступен">Доступен</option>
                        <option value="Продан">Продан</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="editAdImage" class="form-label">Новое фото (оставьте пустым чтобы не менять)</label>
                    <input type="file" class="form-control" id="editAdImage" accept="image/*">
                    <img id="editImagePreview" class="preview-image" style="display: none;">
                    <p>Текущее фото: <span id="currentImage"></span></p>
                </div>
                <button type="submit" class="btn btn-primary">Сохранить изменения</button>
            </form>
        </div>
    </div>

    <script src="admin.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
