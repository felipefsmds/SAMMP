<?php
session_start();

// Se não estiver logado, redireciona para o login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

// Conexão com o banco para pegar dados completos
include_once('config.php');

// Pega os dados do usuário logado
$stmt = $conexao->prepare("SELECT nome_completo, email, usuario FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$result = $stmt->get_result();
$dados = $result->fetch_assoc();

$stmt->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - Realeza Barbearia</title>
    <link rel="stylesheet" href="index.css?v=1.0">
    <style>
        body {
            background-color: #1C1C1C;
            color: white;
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 30px;
        }
        .avatar {
            width: 80px;
            height: 80px;
            background-color: #CBA135;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 20px;
            font-weight: bold;
        }
        .info {
            background-color: #2F2F2F;
            padding: 20px;
            border-radius: 8px;
            max-width: 400px;
            margin: auto;
        }
        .btn-logout {
            background-color: #8B1E1E;
            border: none;
            padding: 10px 20px;
            color: white;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
        }
        .btn-logout:hover {
            background-color: #a52a2a;
        }
    </style>
</head>
<body>

    <div class="avatar">
        <?php echo strtoupper(substr($dados['usuario'], 0, 1)); ?>
    </div>

    <div class="info">
        <h2><?php echo $dados['nome_completo']; ?></h2>
        <p><strong>Usuário:</strong> <?php echo $dados['usuario']; ?></p>
        <p><strong>Email:</strong> <?php echo $dados['email']; ?></p>

        <form action="logout.php" method="POST">
            <button type="submit" class="btn-logout">Sair</button>
        </form>
    </div>

</body>
</html>
