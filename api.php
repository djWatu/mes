<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$dataFile = 'baza_maszyn.json';

// Jeśli plik bazy jeszcze nie istnieje, utwórz go z przykładowymi danymi
if (!file_exists($dataFile)) {
    $initialData = [
        [
            "id" => "M-01",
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

// Pobieranie listy maszyn
if ($method === 'GET') {
    echo file_get_contents($dataFile);
    exit;
}

// Zapisywanie zmian
if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (is_array($input)) {
        // Zapis z blokadą pliku (LOCK_EX), żeby dwie osoby nie nadpisały danych w tej samej milisekundzie
        file_put_contents($dataFile, json_encode($input, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
        echo json_encode(["status" => "success"]);
    } else {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Nieprawidłowe dane"]);
    }
    exit;
}
?>
