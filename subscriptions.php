<?php
header('Content-Type: application/json; charset=utf-8');

const SUBSCRIPTIONS_FILE = './storage/subscriptions.ser';
const LOG_FILE = './storage/log.txt';

function allSubscriptions() {
    if (!file_exists(SUBSCRIPTIONS_FILE) || filesize(SUBSCRIPTIONS_FILE) === 0) {
        return [];
    }

    $content = file_get_contents(SUBSCRIPTIONS_FILE);
    $data = unserialize($content);

    return is_array($data) ? $data : [];
}

function addSubscription($params) {
    $subscriptions = allSubscriptions();
    $subscriptions[] = $params;

    file_put_contents(SUBSCRIPTIONS_FILE, serialize($subscriptions));
}

function logMessage($message) {
    file_put_contents(
        LOG_FILE,
        date('Y-m-d H:i:s') . " - " . $message . PHP_EOL,
        FILE_APPEND | LOCK_EX
    );
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "success" => false,
        "message" => "Некоректний метод запиту"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$jsonData = file_get_contents('php://input');
$inputData = json_decode($jsonData, true);

if (!$inputData) {
    logMessage("Помилка розбору JSON.");
    echo json_encode([
        "success" => false,
        "message" => "Помилка формату JSON!"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$name = trim(htmlspecialchars($inputData['name'] ?? '', ENT_QUOTES, 'UTF-8'));
$email = trim($inputData['email'] ?? '');
$budget = trim(htmlspecialchars($inputData['budget'] ?? '', ENT_QUOTES, 'UTF-8'));
$subject = trim(htmlspecialchars($inputData['subject'] ?? '', ENT_QUOTES, 'UTF-8'));
$message = trim(htmlspecialchars($inputData['message'] ?? '', ENT_QUOTES, 'UTF-8'));

if (!$name || !$email || !$budget || !$subject || !$message) {
    logMessage("Помилка валідації: пропущені обов'язкові поля.");
    echo json_encode([
        "success" => false,
        "message" => "Всі поля є обов'язковими!"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    logMessage("Помилка валідації: невірний формат email.");
    echo json_encode([
        "success" => false,
        "message" => "Невірний формат email!"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$subscriptionData = [
    'name' => $name,
    'email' => $email,
    'budget' => $budget,
    'subject' => $subject,
    'message' => $message,
    'timestamp' => date('Y-m-d H:i:s'),
    'user_ip' => $_SERVER['REMOTE_ADDR']
];

addSubscription($subscriptionData);

logMessage("Нова підписка додана для email: $email");

echo json_encode([
    "success" => true,
    "message" => "Дякуємо за підписку!"
], JSON_UNESCAPED_UNICODE);

exit;