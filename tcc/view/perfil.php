<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';

use App\conexaoDB;

// Garante que a sessão está iniciada (config.php chama session_start se necessário)
if (!isset($_SESSION)) session_start();
// Garante que a sessão esteja iniciada e permite acesso público ao perfil.
// Captura o id da sessão para checar se o visitante está logado.
$sessionUserId = null;
if (isset($_SESSION['id'])) {
    $sessionUserId = (int)$_SESSION['id'];
} elseif (isset($_SESSION['id_usu'])) {
    $sessionUserId = (int)$_SESSION['id_usu'];
} elseif (isset($_SESSION['user_id'])) {
    $sessionUserId = (int)$_SESSION['user_id'];
}

// Determina qual perfil será exibido: preferimos o usuário da sessão (meu perfil). Caso contrário, aceitamos id via GET.
$viewUserId = null;
if (!empty($sessionUserId)) {
    $viewUserId = $sessionUserId;
} elseif (isset($_GET['id']) || isset($_GET['id_usu']) || isset($_GET['user_id'])) {
    $viewUserId = isset($_GET['id']) ? intval($_GET['id']) : (isset($_GET['id_usu']) ? intval($_GET['id_usu']) : intval($_GET['user_id']));
}

// Busca dados do usuário via PDO
$pdo = (new conexaoDB())->getConnection();
$dados = null;
$is_guest = false;
$is_owner = false;
try {
    if (!empty($viewUserId)) {
        // Ajuste para a coluna existente no banco: 'nomecompl'
        $stmt = $pdo->prepare("SELECT id_usu, nomecompl AS nome_completo, email, usuario FROM usuarios WHERE id_usu = ? LIMIT 1");
        $stmt->execute([$viewUserId]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) {
    error_log('Perfil error: ' . $e->getMessage());
}

// Se não encontrou dados, mostramos perfil genérico público
if (!$dados) {
    $dados = [
        'nome_completo' => 'Visitante',
        'email' => '',
        'usuario' => 'convidado'
    ];
    $is_guest = true;
} else {
    // verifica se o visitante logado é o dono do perfil
    if (!empty($sessionUserId) && isset($dados['id_usu']) && (int)$dados['id_usu'] === (int)$sessionUserId) {
        $is_owner = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css?v=1.0">
</head>

<body>
    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="content-area">
        <header class="page-header">
            <div class="auth-buttons">
                <?php if (!empty($sessionUserId)): ?>
                    <a href="logout.php" class="btn-login">Sair</a>
                <?php else: ?>
                    <a href="login_user.php" class="btn-login">Entrar</a>
                    <a href="cadastro_user.php" class="btn-login" style="margin-left:8px">Cadastrar</a>
                <?php endif; ?>
            </div>
            <div class="header-content">
                <?php if ($is_owner): ?>
                    <h1>Meu Perfil</h1>
                    <p>Visualize e atualize suas informações.</p>
                <?php elseif (!$is_guest): ?>
                    <h1>Perfil de <?= htmlspecialchars($dados['usuario']) ?></h1>
                    <p>Visualizando o perfil público deste usuário.</p>
                <?php else: ?>
                    <h1>Perfil Público</h1>
                    <p>Visualize informações públicas do usuário.</p>
                <?php endif; ?>
            </div>
        </header>

        <main class="container">
            <div class="profile-card">
                <div class="avatar-large"><?= strtoupper(substr($dados['usuario'], 0, 1)) ?></div>
                <h2><?= htmlspecialchars($dados['nome_completo']) ?></h2>
                <p><strong>Usuário:</strong> <?= htmlspecialchars($dados['usuario']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($dados['email']) ?></p>

                <div class="profile-actions">
                    <?php if (!$is_guest): ?>
                        <a href="logout.php" class="btn-logout">Sair</a>
                    <?php else: ?>
                        <a href="login_user.php" class="btn-logout" style="background:var(--highlight);">Entrar</a>
                        <a href="cadastro_user.php" class="btn-logout" style="background:transparent;border:1px solid #fff;margin-left:8px;padding:10px 16px;">Cadastrar</a>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <style>
        .profile-card {
            background: #2F2F2F;
            color: #fff;
            padding: 30px;
            border-radius: 12px;
            max-width: 720px;
            margin: 40px auto;
            text-align: center;
        }

        .avatar-large {
            width: 120px;
            height: 120px;
            background: #CBA135;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            margin: 0 auto 20px;
            font-weight: 700;
            color: #111;
        }

        .profile-actions { margin-top: 20px; }
        .btn-logout { background:#8B1E1E; color:#fff; padding:10px 18px; border-radius:6px; text-decoration:none; }
        .btn-logout:hover { background:#a52a2a; }
    </style>

</body>

</html>
