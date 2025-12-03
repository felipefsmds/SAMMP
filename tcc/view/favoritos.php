<?php
// Inicia a sessão (essencial para que $_SESSION funcione)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';

use App\conexaoDB;

if(!isset($_SESSION['id_usu'])){
    header('Location: login_user.php');
    exit;
}
// --- 1. CONFIGURAÇÃO INICIAL E BUSCA DE IDs FAVORITOS ---

$is_logged_in = isset($_SESSION['user_id']);
$favoritos = [];
$favorite_ids = [];

// Garante que as constantes necessárias estão definidas
if (!defined('BASE_URL')) {
    define('BASE_URL', '/');
}
if (!defined('PATH_IMG_BARBEARIA')) {
    define('PATH_IMG_BARBEARIA', '/assets/imagens/barbearias/'); 
}

// Verifica se a lista de IDs favoritos foi enviada via POST ou GET
if ($is_logged_in) {
    // Tenta obter os IDs favoritos do formulário enviado pelo JavaScript
    $ids_string = filter_input(INPUT_POST, 'favorite_ids', FILTER_SANITIZE_SPECIAL_CHARS);
    
    // Se a lista estiver vazia, usa uma string vazia para evitar problemas
    $ids_string = trim($ids_string ?? '');
    
    if (!empty($ids_string)) {
        // Converte a string de IDs separada por vírgula em um array de inteiros seguros
        $ids_array = explode(',', $ids_string);
        $safe_ids = array_map('intval', $ids_array);
        
        // Remove zeros ou IDs inválidos após a conversão para int
        $favorite_ids = array_filter($safe_ids);
    }
}

// --- 2. CONSULTA AO BANCO DE DADOS (Se houver IDs para buscar) ---

if (!empty($favorite_ids)) {
    try {
        $conexao = (new conexaoDB())->getConnection();
        
        // Cria placeholders (? , ? , ?) para a cláusula IN
        $placeholders = implode(',', array_fill(0, count($favorite_ids), '?'));
        
        $stmt = $conexao->prepare("
            SELECT id_brs, nome_social, endereco, foto 
            FROM barbearias 
            WHERE id_brs IN ({$placeholders})
            ORDER BY nome_social ASC
        ");
        
        // Executa a query com o array de IDs
        $stmt->execute($favorite_ids);
        $favoritos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (Exception $e) {
        error_log('Erro ao carregar favoritos via PHP: ' . $e->getMessage());
        $favoritos = [];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Favoritos</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css?v=1.0">
</head>

<body>
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="content-area">
        <header class="page-header">
            <div class="header-content">
                <h1>Meus Favoritos</h1>
                <p>Barbearias que você favoritou.</p>
            </div>
        </header>

        <main class="container">
            <h2 class="section-title">Barbearias Favoritas</h2>

            <form id="favorite-form" method="POST" style="display:none;">
                <input type="hidden" name="favorite_ids" id="favorite_ids_input" value="">
            </form>

            <section class="barber-list">
                <?php if (!$is_logged_in): ?>
                    <p class="no-results">Você precisa estar logado para ver seus favoritos. <a href="login_user.php">Entrar</a></p>
                <?php else: ?>
                    <?php if (empty($favoritos) && empty($favorite_ids)): ?>
                        <p class="no-results" id="initial-loading">Carregando favoritos do seu navegador...</p>
                    <?php elseif (empty($favoritos) && !empty($favorite_ids)): ?>
                        <p class="no-results">Nenhuma barbearia encontrada com base nos seus favoritos salvos.</p>
                    <?php else: ?>
                        <?php foreach ($favoritos as $b): ?>
                            <?php
                            $id = htmlspecialchars($b['id_brs']);
                            $caminho_base = defined('PATH_IMG_BARBEARIA') ? PATH_IMG_BARBEARIA : '/caminho/padrao/imagens/';
                            
                            if (!empty($b['foto'])) {
                                $img = $caminho_base . $b['foto'];
                            } else {
                                $img = $caminho_base . "sem_imagem.png";
                            }
                            ?>
                            <a href="<?= BASE_URL ?>/barbearia.php?id_brs=<?= $id ?>" 
                               class="barber-card" 
                               data-barber-id="<?= $id ?>">

                                <div class="favorite-toggle is-favorite"></div>

                                <img class="card-image"
                                    src="<?= htmlspecialchars($img) ?>"
                                    alt="<?= htmlspecialchars($b['nome_social']) ?>">

                                <div class="card-info">
                                    <h3 class="card-title"><?= htmlspecialchars($b['nome_social']) ?></h3>
                                    <p class="card-address"><?= htmlspecialchars($b['endereco']) ?></p>
                                    <div class="card-details">
                                        <span class="rating">Saiba mais</span>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        
        function getFavoritos() {
            try {
                // Lê os IDs do localStorage e garante que são números inteiros
                const ids = JSON.parse(localStorage.getItem("idbrs")) || [];
                return ids.map(id => parseInt(id)).filter(id => !isNaN(id));
            } catch {
                return [];
            }
        }
        
        const form = document.getElementById('favorite-form');
        const input = document.getElementById('favorite_ids_input');
        const isPageLoadedWithData = <?= json_encode(!empty($favoritos)) ?>;
        
        // Verifica se a página acabou de ser carregada sem dados (primeira visita/recarregamento)
        if (!isPageLoadedWithData) {
            const favoriteIds = getFavoritos();
            
            if (favoriteIds.length > 0) {
                // Preenche o campo oculto com a lista de IDs separada por vírgula
                input.value = favoriteIds.join(',');
                
                // Envia o formulário para recarregar a página com os IDs no POST
                form.submit();
            } else {
                // Se não houver favoritos no localStorage, mostra a mensagem de "sem favoritos"
                const initialLoading = document.getElementById('initial-loading');
                if (initialLoading) {
                    initialLoading.textContent = 'Você ainda não favoritou nenhuma barbearia. 😔';
                }
            }
        }

        // --- Lógica de Remoção (AINDA PRECISA DE AJAX para atualizar o DB/localStorage) ---
        // Se o usuário clicar no toggle, precisamos removê-lo do localStorage e do DOM.
        
        document.querySelectorAll('.favorite-toggle').forEach(toggle => {
            toggle.addEventListener('click', (e) => {
                e.preventDefault(); 
                e.stopPropagation();

                const card = toggle.closest('.barber-card');
                const barberId = card.getAttribute('data-barber-id');

                if (!confirm('Remover esta barbearia dos seus favoritos?')) return;

                // 1. Remove do localStorage
                let favoritos = getFavoritos().filter(id => id != barberId);
                localStorage.setItem("idbrs", JSON.stringify(favoritos));

                // 2. Remove do DOM
                card.parentNode && card.parentNode.removeChild(card);
                
                // Opcional: Recarregar a página ou fazer AJAX para sincronizar o DB aqui.
                // Como não queremos recarregar, o DB DEVE ser atualizado via AJAX (toggle_favorite.php)

                fetch('../toggle_favorite.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `barber_id=${encodeURIComponent(barberId)}&action=remove`
                })
                .then(() => {
                    // Após a remoção visual e no localStorage, o usuário vê o resultado.
                    // O recarregamento não é necessário neste ponto.
                })
                .catch(err => {
                    console.error('Erro ao sincronizar remoção:', err);
                    alert('Erro ao sincronizar com o servidor. Recarregue a página.');
                });
            });
        });
        
    });
    </script>
</body>
</html>