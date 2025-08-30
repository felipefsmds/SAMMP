<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$dados = json_decode(file_get_contents("php://input"), true);

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Conexão com MySQL
$conn = new mysqli("localhost", "usuario", "senha", "realeza");
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Erro na conexão: " . $conn->connect_error]);
    exit;
}

$nome = $dados['nome'] ?? '';
$slogan = $dados['slogan'] ?? '';
$sobre = $dados['sobre'] ?? '';
$fotos = json_encode($dados['fotos'] ?? []);
$servicos = json_encode($dados['servicos'] ?? []);
$contatos = json_encode($dados['contatos'] ?? []);

// Apaga dados antigos para manter apenas 1 registro por barbeiro
$conn->query("DELETE FROM barbeiro");

$stmt = $conn->prepare("INSERT INTO barbeiro (nome, slogan, fotos, servicos, sobre, contatos) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $nome, $slogan, $fotos, $servicos, $sobre, $contatos);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Salvo com sucesso!"]);
} else {
    echo json_encode(["success" => false, "message" => "Erro ao salvar: " . $stmt->error]);
}
$stmt->close();
$conn->close();
?>