<?php
// Отключаем вывод ошибок на экран
ini_set('display_errors', 0);
error_reporting(E_ALL);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

$servername = "localhost";
$username = "maks";
$password = "maks";
$dbname = "praktik";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(['error' => 'Connection failed: ' . $conn->connect_error]));
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

// Отладка - записываем в лог (не выводим на экран)
error_log("Method: " . $method);
error_log("Input: " . print_r($input, true));

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Получить один объект
            $id = intval($_GET['id']);
            $sql = "SELECT o.*, (
                SELECT i.imagepath 
                FROM images i 
                WHERE i.propertyid = o.id 
                LIMIT 1
            ) as imagepath 
            FROM object o 
            WHERE o.id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            
            // Собираем все изображения для объекта
            if ($row) {
                $sql_images = "SELECT imagepath FROM images WHERE propertyid = ?";
                $stmt_images = $conn->prepare($sql_images);
                $stmt_images->bind_param("i", $id);
                $stmt_images->execute();
                $result_images = $stmt_images->get_result();
                $images = [];
                while ($img_row = $result_images->fetch_assoc()) {
                    $images[] = $img_row['imagepath'];
                }
                $row['images'] = $images;
            }
            
            echo json_encode($row);
        } else {
            // Получить все объекты
            $sql = "SELECT o.*, (
                SELECT i.imagepath 
                FROM images i 
                WHERE i.propertyid = o.id 
                LIMIT 1
            ) as imagepath 
            FROM object o 
            ORDER BY o.createdat DESC";
            $result = $conn->query($sql);
            $objects = [];
            while ($row = $result->fetch_assoc()) {
                // Получаем все изображения для каждого объекта
                $property_id = $row['id'];
                $sql_images = "SELECT imagepath FROM images WHERE propertyid = ?";
                $stmt_images = $conn->prepare($sql_images);
                $stmt_images->bind_param("i", $property_id);
                $stmt_images->execute();
                $result_images = $stmt_images->get_result();
                $images = [];
                while ($img_row = $result_images->fetch_assoc()) {
                    $images[] = $img_row['imagepath'];
                }
                $row['images'] = $images;
                $row['image'] = isset($row['imagepath']) ? $row['imagepath'] : 'property1.JPG';
                $objects[] = $row;
            }
            echo json_encode($objects);
        }
        break;

    case 'POST':
        // Добавить новый объект
        $ownerid = $input['ownerid'] ?? null; // Проверяем наличие ownerid
        $title = $input['title'] ?? '';
        $address = $input['address'] ?? '';
        $description = $input['description'] ?? '';
        $price = $input['price'] ?? 0;
        $status = $input['status'] ?? 'Доступен';
        $images = $input['images'] ?? [];

        if (empty($title) || empty($description) || empty($price)) {
            echo json_encode(['error' => 'Title, description and price are required']);
            break;
        }

        // Проверяем существование пользователя с указанным ownerid
        if ($ownerid !== null) {
            $check_user_sql = "SELECT id FROM users WHERE id = ?";
            $check_stmt = $conn->prepare($check_user_sql);
            $check_stmt->bind_param("i", $ownerid);
            $check_stmt->execute();
            $user_result = $check_stmt->get_result();
            
            if ($user_result->num_rows === 0) {
                echo json_encode(['error' => 'User with ID ' . $ownerid . ' does not exist']);
                break;
            }
        } else {
            // Создаем пользователя по умолчанию если его нет
            $default_user_sql = "INSERT IGNORE INTO users (id, name, email, password, phone) VALUES (1, 'Admin', 'admin@example.com', 'admin123', '1234567890')";
            $conn->query($default_user_sql);
            $ownerid = 1;
        }

        // Вставляем объект
        $sql = "INSERT INTO object (ownerid, title, address, description, price, status, createdat) VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssds", $ownerid, $title, $address, $description, $price, $status);
        
        if ($stmt->execute()) {
            $object_id = $conn->insert_id;
            
            // Добавляем изображения в таблицу images
            if (!empty($images)) {
                $sql_img = "INSERT INTO images (propertyid, imagepath) VALUES (?, ?)";
                $stmt_img = $conn->prepare($sql_img);
                foreach ($images as $image) {
                    // Проверяем длину имени файла (ограничение 30 символов в БД)
                    if (strlen($image) > 30) {
                        // Обрезаем имя файла или генерируем короткое имя
                        $image = substr($image, -30); // Берем последние 30 символов
                    }
                    $stmt_img->bind_param("is", $object_id, $image);
                    if (!$stmt_img->execute()) {
                        echo json_encode(['error' => 'Failed to insert image: ' . $stmt_img->error]);
                        $conn->close();
                        exit;
                    }
                }
            }
            
            echo json_encode(['success' => true, 'id' => $object_id]);
        } else {
            echo json_encode(['error' => 'Failed to add object: ' . $stmt->error]);
        }
        break;

    case 'PUT':
        // Обновить объект
        $id = intval($_GET['id'] ?? 0);
        $ownerid = $input['ownerid'] ?? null;
        $title = $input['title'] ?? '';
        $address = $input['address'] ?? '';
        $description = $input['description'] ?? '';
        $price = $input['price'] ?? 0;
        $status = $input['status'] ?? 'Доступен';
        $images = $input['images'] ?? [];

        if ($id === 0 || empty($title) || empty($description) || empty($price)) {
            echo json_encode(['error' => 'ID, title, description and price are required']);
            break;
        }

        // Проверяем существование пользователя с указанным ownerid
        if ($ownerid !== null) {
            $check_user_sql = "SELECT id FROM users WHERE id = ?";
            $check_stmt = $conn->prepare($check_user_sql);
            $check_stmt->bind_param("i", $ownerid);
            $check_stmt->execute();
            $user_result = $check_stmt->get_result();
            
            if ($user_result->num_rows === 0) {
                echo json_encode(['error' => 'User with ID ' . $ownerid . ' does not exist']);
                break;
            }
        } else {
            // Создаем пользователя по умолчанию если его нет
            $default_user_sql = "INSERT IGNORE INTO users (id, name, email, password, phone) VALUES (1, 'Admin', 'admin@example.com', 'admin123', '1234567890')";
            $conn->query($default_user_sql);
            $ownerid = 1;
        }

        // Обновляем объект
        $sql = "UPDATE object SET ownerid = ?, title = ?, address = ?, description = ?, price = ?, status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssdsi", $ownerid, $title, $address, $description, $price, $status, $id);
        
        if ($stmt->execute()) {
            // Если есть новые изображения, обновляем их
            if (!empty($images)) {
                // Удаляем старые изображения
                $sql_delete = "DELETE FROM images WHERE propertyid = ?";
                $stmt_delete = $conn->prepare($sql_delete);
                $stmt_delete->bind_param("i", $id);
                $stmt_delete->execute();
                
                // Добавляем новые изображения
                $sql_img = "INSERT INTO images (propertyid, imagepath) VALUES (?, ?)";
                $stmt_img = $conn->prepare($sql_img);
                foreach ($images as $image) {
                    // Проверяем длину имени файла (ограничение 30 символов в БД)
                    if (strlen($image) > 30) {
                        // Обрезаем имя файла или генерируем короткое имя
                        $image = substr($image, -30); // Берем последние 30 символов
                    }
                    $stmt_img->bind_param("is", $id, $image);
                    if (!$stmt_img->execute()) {
                        echo json_encode(['error' => 'Failed to insert image: ' . $stmt_img->error]);
                        $conn->close();
                        exit;
                    }
                }
            }
            
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Failed to update object: ' . $stmt->error]);
        }
        break;

    case 'DELETE':
        // Удалить объект
        $id = intval($_GET['id'] ?? 0);
        
        if ($id === 0) {
            echo json_encode(['error' => 'ID is required']);
            break;
        }

        // Изображения удалятся автоматически благодаря CASCADE
        $sql = "DELETE FROM object WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Failed to delete object']);
        }
        break;

    default:
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

$conn->close();
?>
