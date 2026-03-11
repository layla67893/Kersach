let favorites = JSON.parse(localStorage.getItem('favorites')) || {};  // Объект для хранения избранных объектов
let reviews = JSON.parse(localStorage.getItem('reviews')) || {};  // Объект для хранения отзывов по объектам недвижимости

// Обработчик события, чтобы обновить кнопки избранного при загрузке страницы
document.addEventListener("DOMContentLoaded", () => {
    updateFavoriteButtons();
});

// Функция для добавления/удаления объекта из избранного
function addToFavorites(propertyName, button) {
    if (!favorites[propertyName]) {
        // Добавляем объект в избранное
        favorites[propertyName] = true;
        button.classList.add("red");
        button.textContent = "Удалить из избранного";
        alert(propertyName + ' добавлен в избранное!');
    } else {
        // Удаляем объект из избранного
        delete favorites[propertyName];
        button.classList.remove("red");
        button.textContent = "Добавить в избранное";
        alert(propertyName + ' удалён из избранного!');
    }
    // Сохраняем обновленный список в localStorage
    localStorage.setItem('favorites', JSON.stringify(favorites));
}

// Функция для обновления состояния кнопок избранного на странице
function updateFavoriteButtons() {
    document.querySelectorAll('.favorite-button').forEach(button => {
        const propertyName = button.dataset.propertyName;
        if (favorites[propertyName]) {
            // Если объект в избранном, изменяем текст и стиль кнопки
            button.classList.add("red");
            button.textContent = "Удалить из избранного";
        } else {
            // Если объект не в избранном, восстанавливаем исходное состояние кнопки
            button.classList.remove("red");
            button.textContent = "Добавить в избранное";
        }
    });
}

// Функция для отображения галереи изображений в модальном окне
function showImageGallery(firstImage, images) {
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const gallery = document.getElementById('imageGallery');

    modal.style.display = "block";
    modalImage.src = firstImage;
    gallery.innerHTML = ''; // Очищаем галерею перед добавлением новых изображений

    images.forEach(image => {
        let imgElement = document.createElement('img');
        imgElement.src = image;
        gallery.appendChild(imgElement);
    });
}

// Функция для закрытия модального окна с изображениями
function closeImageModal() {
    document.getElementById('imageModal').style.display = "none";
}

// Функция для отображения подробной информации об объекте недвижимости
function showDetails(name, price, details, lat, lng) {
    document.getElementById("propertyName").innerText = name;
    document.getElementById("propertyPrice").innerText = price;
    document.getElementById("propertyDetails").innerText = details;

    initMap(lat, lng);  // Инициализируем карту с местоположением объекта
    document.getElementById("detailsModal").style.display = "block";  // Показываем модальное окно
    displayReviews(name);  // Отображаем отзывы о данном объекте
}

// Функция для закрытия модального окна с деталями объекта
function closeDetailsModal() {
    document.getElementById('detailsModal').style.display = "none";
}

// Функция для инициализации карты Google Maps с заданными координатами
function initMap(lat, lng) {
    const map = new google.maps.Map(document.getElementById("propertyMap"), {
        center: { lat: lat, lng: lng },
        zoom: 15,
    });

    new google.maps.Marker({
        position: { lat: lat, lng: lng },
        map,
        title: "Местоположение объекта",
    });
}

// Функция для отображения отзывов о выбранном объекте
function displayReviews(propertyName) {
    const reviewsList = document.getElementById('reviewsList');
    reviewsList.innerHTML = '';  // Очищаем список перед добавлением новых отзывов

    if (reviews[propertyName]) {
        // Если есть отзывы для этого объекта, отображаем их
        reviews[propertyName].forEach((review, index) => {
            const li = document.createElement('li');
            li.innerText = review;

            // Создаем кнопку для удаления отзыва
            const deleteButton = document.createElement('button');
            deleteButton.textContent = "Удалить";
            deleteButton.classList.add("delete-review-button");
            deleteButton.onclick = () => deleteReview(propertyName, index);  // Передаем название объекта и индекс отзыва

            // Добавляем кнопку удаления к отзыву
            li.appendChild(deleteButton);
            reviewsList.appendChild(li);
        });
    }
}

// Функция для отправки нового отзыва
function submitReview() {
    const propertyName = document.getElementById('propertyName').innerText;
    const newReview = document.getElementById('newReview').value.trim();

    if (!newReview) {
        alert("Пожалуйста, введите отзыв!");
        return;
    }

    if (!reviews[propertyName]) {
        reviews[propertyName] = [];  // Если для объекта еще нет отзывов, создаем пустой массив
    }

    reviews[propertyName].push(newReview);  // Добавляем новый отзыв
    localStorage.setItem('reviews', JSON.stringify(reviews));  // Сохраняем отзывы в localStorage

    displayReviews(propertyName);  // Обновляем отображение отзывов
    document.getElementById('newReview').value = '';  // Очищаем поле ввода
}

// Функция для удаления отзыва
function deleteReview(propertyName, reviewIndex) {
    // Удаляем отзыв по индексу из массива
    reviews[propertyName].splice(reviewIndex, 1);

    // Обновляем данные в localStorage
    localStorage.setItem('reviews', JSON.stringify(reviews));

    // Обновляем отображение отзывов
    displayReviews(propertyName);
}
function showDetails(name, price, details, lat, lng) {
    document.getElementById("propertyName").innerText = name;
    document.getElementById("propertyPrice").innerText = price;
    document.getElementById("propertyDetails").innerText = details;

    // Открытие модального окна
    const modal = document.getElementById("detailsModal");
    modal.classList.add("show");

    initMap(lat, lng);  // Инициализация карты (если нужно)

    displayReviews(name);  // Показ отзывов
}

// Функция для закрытия модального окна
function closeDetailsModal() {
    const modal = document.getElementById("detailsModal");
    modal.classList.remove("show");
}
 function openHelpModal() {
        document.getElementById("helpModal").classList.add("show");
    }

    function closeHelpModal() {
        document.getElementById("helpModal").classList.remove("show");
    }


