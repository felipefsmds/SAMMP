<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$conn = new mysqli("localhost", "usuario", "senha", "realeza");
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Erro na conexão: " . $conn->connect_error]);
    exit;
}

$res = $conn->query("SELECT * FROM barbeiro ORDER BY id DESC LIMIT 1");
if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    echo json_encode([
        "success" => true,
        "data" => [
            "nome" => $row["nome"],
            "slogan" => $row["slogan"],
            "fotos" => json_decode($row["fotos"], true),
            "servicos" => json_decode($row["servicos"], true),
            "sobre" => $row["sobre"],
            "contatos" => json_decode($row["contatos"], true)
        ]
    ]);
} else {
    echo json_encode(["success" => true, "data" => null]);
}
$conn->close();
?>