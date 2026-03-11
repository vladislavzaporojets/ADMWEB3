<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем данные
    $fullname = $_POST['fullname'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $birthdate = $_POST['birthdate'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $languages = $_POST['languages'] ?? [];
    $biography = $_POST['biography'] ?? '';
    $agreement = isset($_POST['agreement']) ? 1 : 0;
    
    // Начинаем транзакцию
    $conn->begin_transaction();
    
    try {
        // Вставка в таблицу users (с префиксом form_)
        $stmt = $conn->prepare("
            INSERT INTO form_users (full_name, phone, email, birth_date, gender, biography, agreement_accepted) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->bind_param("ssssssi", $fullname, $phone, $email, $birthdate, $gender, $biography, $agreement);
        
        if (!$stmt->execute()) {
            throw new Exception("Ошибка при сохранении пользователя");
        }
        
        $user_id = $conn->insert_id;
        $stmt->close();
        
        // Сохраняем выбранные языки
        if (!empty($languages)) {
            foreach ($languages as $lang_name) {
                // Получаем ID языка из справочника
                $lang_stmt = $conn->prepare("SELECT id FROM form_programming_languages WHERE name = ?");
                $lang_stmt->bind_param("s", $lang_name);
                $lang_stmt->execute();
                $result = $lang_stmt->get_result();
                
                if ($row = $result->fetch_assoc()) {
                    $lang_id = $row['id'];
                    
                    // Вставляем связь
                    $link_stmt = $conn->prepare("INSERT INTO form_user_languages (user_id, language_id) VALUES (?, ?)");
                    $link_stmt->bind_param("ii", $user_id, $lang_id);
                    $link_stmt->execute();
                    $link_stmt->close();
                }
                $lang_stmt->close();
            }
        }
        
        // Подтверждаем транзакцию
        $conn->commit();
        header("Location: index.php?success=1");
        
    } catch (Exception $e) {
        $conn->rollback();
        $errorMsg = urlencode("Ошибка базы данных: " . $e->getMessage());
        header("Location: index.php?error=" . $errorMsg);
    }
    
} else {
    header("Location: index.php");
}
exit;
?>