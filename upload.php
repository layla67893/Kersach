<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

if (!isset($_FILES['image'])) {
    echo json_encode(['error' => 'No file uploaded']);
    exit;
}

$file = $_FILES['image'];
$uploadDir = 'photo/';
$allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

// Проверка типа файла
$fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($fileExtension, $allowedTypes)) {
    echo json_encode(['error' => 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes)]);
    exit;
}

// Проверка размера файла (максимум 5MB)
if ($file['size'] > 5 * 1024 * 1024) {
    echo json_encode(['error' => 'File size too large. Maximum 5MB']);
    exit;
}

// Создание уникального имени файла
$fileName = uniqid() . '.' . $fileExtension;
$uploadPath = $uploadDir . $fileName;

// Загрузка файла
if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
    echo json_encode(['success' => true, 'filename' => $fileName]);
} else {
    $error = error_get_last();
    echo json_encode(['error' => 'Failed to upload file. Details: ' . ($error ? $error['message'] : 'Unknown error'), 'tmp_name' => $file['tmp_name'], 'upload_path' => $uploadPath]);
}
?>
