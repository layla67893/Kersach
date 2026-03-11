let advertisements = [];

// Загрузка объявлений при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    loadAdvertisements();
    
    // Предпросмотр изображения при добавлении
    document.getElementById('adImage').addEventListener('change', function(e) {
        previewImage(e.target, 'imagePreview');
    });
    
    // Предпросмотр изображения при редактировании
    document.getElementById('editAdImage').addEventListener('change', function(e) {
        previewImage(e.target, 'editImagePreview');
    });
    
    // Обработка формы добавления
    document.getElementById('addAdForm').addEventListener('submit', function(e) {
        e.preventDefault();
        addAdvertisement();
    });
    
    // Обработка формы редактирования
    document.getElementById('editAdForm').addEventListener('submit', function(e) {
        e.preventDefault();
        updateAdvertisement();
    });
});

// Загрузка всех объявлений
async function loadAdvertisements() {
    try {
        const response = await fetch('api.php');
        advertisements = await response.json();
        displayAdvertisements();
    } catch (error) {
        console.error('Ошибка загрузки объявлений:', error);
        alert('Ошибка при загрузке объявлений');
    }
}

// Отображение объявлений
function displayAdvertisements() {
    const adsList = document.getElementById('adsList');
    
    if (advertisements.length === 0) {
        adsList.innerHTML = '<p>Нет объявлений</p>';
        return;
    }
    
    adsList.innerHTML = advertisements.map(ad => {
        const currentImage = ad.image || (ad.images && ad.images.length > 0 ? ad.images[0] : 'property1.JPG');
        return `
        <div class='ad-item'>
            <img src="photo/${currentImage}" alt="${ad.title}" class="ad-image">
            <div class="ad-info">
                <h4>${ad.title}</h4>
                <p><strong>Адрес:</strong> ${ad.address}</p>
                <p>${ad.description}</p>
                <p><strong>Цена: ${formatPrice(ad.price)} руб.</strong></p>
                <p><strong>Статус: ${ad.status}</strong></p>
                <small>Создано: ${new Date(ad.createdat).toLocaleDateString('ru-RU')}</small>
            </div>
            <div class="ad-actions">
                <button class="btn btn-edit" onclick="editAd(${ad.id})">Редактировать</button>
                <button class="btn btn-delete" onclick="deleteAd(${ad.id})">Удалить</button>
            </div>
        </div>
    `;
    }).join('');
}

// Добавление нового объявления
async function addAdvertisement() {
    const form = document.getElementById('addAdForm');
    const formData = new FormData();
    
    const imageFile = document.getElementById('adImage').files[0];
    if (!imageFile) {
        alert('Пожалуйста, выберите изображение');
        return;
    }
    
    try {
        // Сначала загружаем изображение
        formData.append('image', imageFile);
        const uploadResponse = await fetch('upload.php', {
            method: 'POST',
            body: formData
        });
        
        const uploadResult = await uploadResponse.json();
        
        if (!uploadResult.success) {
            alert('Ошибка загрузки изображения: ' + uploadResult.error);
            return;
        }
        
        // Затем добавляем объект
        const adData = {
            title: document.getElementById('adTitle').value,
            address: document.getElementById('adAddress').value,
            description: document.getElementById('adDescription').value,
            price: parseFloat(document.getElementById('adPrice').value),
            status: document.getElementById('adStatus').value,
            images: [uploadResult.filename]
        };
        
        const response = await fetch('api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(adData)
        });
        
        // Проверяем статус ответа
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const responseText = await response.text();
        console.log('Raw response:', responseText); // Отладка
        
        let result;
        try {
            result = JSON.parse(responseText);
        } catch (e) {
            console.error('JSON parse error:', e);
            console.error('Response text:', responseText);
            throw new Error('Invalid JSON response from server: ' + responseText);
        }
        
        console.log('API Response:', result); // Добавляем отладку
        
        if (result.success) {
            alert('Объект успешно добавлен!');
            form.reset();
            document.getElementById('imagePreview').style.display = 'none';
            loadAdvertisements();
        } else {
            console.error('API Error:', result.error); // Добавляем отладку
            alert('Ошибка добавления объекта: ' + result.error);
        }
    } catch (error) {
        console.error('Full error details:', error);
        console.error('Error stack:', error.stack);
        alert('Произошла ошибка при добавлении объекта. Подробности в консоли браузера.');
    }
}

// Редактирование объявления
function editAd(id) {
    console.log('editAd called with id:', id);
    console.log('advertisements:', advertisements);
    
    const ad = advertisements.find(a => a.id === id);
    console.log('found ad:', ad);
    
    if (!ad) {
        console.error('Advertisement not found with id:', id);
        return;
    }
    
    document.getElementById('editAdId').value = ad.id;
    document.getElementById('editAdTitle').value = ad.title;
    document.getElementById('editAdAddress').value = ad.address;
    document.getElementById('editAdDescription').value = ad.description;
    document.getElementById('editAdPrice').value = ad.price;
    document.getElementById('editAdStatus').value = ad.status;
    
    // Показываем текущее изображение
    const preview = document.getElementById('editImagePreview');
    const currentImage = ad.image || (ad.images && ad.images.length > 0 ? ad.images[0] : 'property1.JPG');
    preview.src = `photo/${currentImage}`;
    preview.style.display = 'block';
    document.getElementById('currentImage').textContent = currentImage;
    
    console.log('Opening modal...');
    document.getElementById('editModal').style.display = 'block';
}

// Обновление объявления
async function updateAdvertisement() {
    const id = document.getElementById('editAdId').value;
    const imageFile = document.getElementById('editAdImage').files[0];
    
    try {
        let images = [];
        
        // Если выбрано новое изображение, загружаем его
        if (imageFile) {
            const formData = new FormData();
            formData.append('image', imageFile);
            
            const uploadResponse = await fetch('upload.php', {
                method: 'POST',
                body: formData
            });
            
            const uploadResult = await uploadResponse.json();
            
            if (!uploadResult.success) {
                alert('Ошибка загрузки изображения: ' + uploadResult.error);
                return;
            }
            
            images = [uploadResult.filename];
        } else {
            // Используем текущие изображения
            const currentAd = advertisements.find(a => a.id == id);
            images = currentAd.images || [currentAd.image];
        }
        
        // Подготавливаем данные для обновления
        const adData = {
            title: document.getElementById('editAdTitle').value,
            address: document.getElementById('editAdAddress').value,
            description: document.getElementById('editAdDescription').value,
            price: parseFloat(document.getElementById('editAdPrice').value),
            status: document.getElementById('editAdStatus').value,
            images: images
        };
        
        const response = await fetch(`api.php?id=${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(adData)
        });
        
        // Проверяем статус ответа
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const responseText = await response.text();
        console.log('Raw PUT response:', responseText); // Отладка
        
        let result;
        try {
            result = JSON.parse(responseText);
        } catch (e) {
            console.error('JSON parse error in PUT:', e);
            console.error('Response text:', responseText);
            throw new Error('Invalid JSON response from server: ' + responseText);
        }
        
        console.log('PUT API Response:', result); // Отладка
        
        if (result.success) {
            alert('Объект успешно обновлен!');
            closeEditModal();
            loadAdvertisements();
        } else {
            alert('Ошибка обновления объекта: ' + result.error);
        }
    } catch (error) {
        console.error('Ошибка:', error);
        alert('Произошла ошибка при обновлении объекта');
    }
}

// Удаление объявления
async function deleteAd(id) {
    if (!confirm('Вы уверены, что хотите удалить это объявление?')) {
        return;
    }
    
    try {
        const response = await fetch(`api.php?id=${id}`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Объект успешно удален!');
            loadAdvertisements();
        } else {
            alert('Ошибка удаления объекта: ' + result.error);
        }
    } catch (error) {
        console.error('Ошибка:', error);
        alert('Произошла ошибка при удалении объявления');
    }
}

// Закрытие модального окна редактирования
function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
    document.getElementById('editAdForm').reset();
    document.getElementById('editImagePreview').style.display = 'none';
}

// Предпросмотр изображения
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}

// Форматирование цены
function formatPrice(price) {
    return new Intl.NumberFormat('ru-RU').format(price);
}

// Закрытие модального окна при клике вне его
window.onclick = function(event) {
    const modal = document.getElementById('editModal');
    if (event.target === modal) {
        closeEditModal();
    }
}
