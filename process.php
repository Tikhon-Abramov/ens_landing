<?php
require_once('config.php');
require_once('k.phar');
$response = array();
$data = $_GET;

if (!is_empty($data['name']) && !is_empty($data['kno']) && !is_empty($data['message'])) {

    try {
        $db->query('INSERT INTO `feedback`(`name`, `kno`, `text`) VALUES (?s,?s,?s)', $data['name'], $data['kno'], $data['message']);
        $response['success'] = true;
        $response['message'] = 'Форма успешно отправлена';
    } catch (\Throwable $th) {
        $response['success'] = false;
        $response['message'] = 'Ошибка при сохранении данных';
        $response['details'] = $th->getMessage();
    }
} else {
    $response['success'] = false;
    $response['message'] = 'Пожалуйста, заполните все поля';
}

echo json_encode($response);
