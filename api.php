<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$dataFile = 'baza_maszyn.json';

if (!file_exists($dataFile)) {
    $initialData = [
        [
            "uid" => "m_1",
            "name" => "Tokarka CNC Haas",
            "location" => "Hala A - Obróbka",
            "updatedBy" => "System",
            "updatedAt" => date("d.m.Y H:i"),
            "history" => [
                ["location" => "Hala A - Obróbka", "by" => "System", "date" => date("d.m.Y H:i")]
            ]
        ]
    ];
    file_put_contents($dataFile, json_encode($initialData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    echo file_get_contents($dataFile);
    exit;
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (is_array($input)) {
        file_put_contents($dataFile, json_encode($input, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
        echo json_encode(["status" => "success"]);
    } else {
        http_response_code(400);
        echo json_encode(["status" => "error"]);
    }
    exit;
}
?>
