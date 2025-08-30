<?php
// Incluir o arquivo de conexão
include('db.php');

// Verificar se o formulário foi submetido
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome_completo = $_POST['nome_completo'];
    $email = $_POST['email'];
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    // Validar se os campos não estão vazios
    if (empty($nome_completo) || empty($email) || empty($usuario) || empty($senha)) {
        echo 'Todos os campos são obrigatórios!';
        exit();
    }

    // Verificar se o email ou o usuário já existem no banco de dados
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? OR usuario = ?");
    $stmt->execute([$email, $usuario]);
    if ($stmt->rowCount() > 0) {
        echo 'Este e-mail ou usuário já está registrado!';
        exit();
    }

    // Hash da senha
    $hashedSenha = password_hash($senha, PASSWORD_DEFAULT);

    // Inserir o novo usuário no banco de dados
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome_completo, email, usuario, senha) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nome_completo, $email, $usuario, $hashedSenha]);

    echo 'Usuário registrado com sucesso!';
}
?>

<form method="POST">
    <label for="nome_completo">Nome Completo:</label><br>
    <input type="text" id="nome_completo" name="nome_completo" required><br>
    
    <label for="email">E-mail:</label><br>
    <input type="email" id="email" name="email" required><br>
    
    <label for="usuario">Usuário:</label><br>
    <input type="text" id="usuario" name="usuario" required><br>
    
    <label for="senha">Senha:</label><br>
    <input type="password" id="senha" name="senha" required><br>
    
    <button type="submit">Cadastrar</button>
</form>
