<?php
require './vendor/autoload.php';
require 'config/config.php';

use App\conexaoDB;

$conexao = (new conexaoDB())->getConnection();

// Verifica sessão
$is_logged_in = isset($_SESSION['user_id']);

// Variáveis
$barbearias = [];
$pesquisa = filter_input(INPUT_GET, 'q', FILTER_SANITIZE_SPECIAL_CHARS);
$pesquisa = trim($pesquisa ?? '');

// Limita tamanho
if (strlen($pesquisa) > 50) {
    $pesquisa = substr($pesquisa, 0, 50);
}

// Permite somente caracteres seguros
$pesquisa = preg_replace('/[^a-zA-Z0-9áàâãéèêíïóôõúçÁÀÂÃÉÈÊÍÏÓÔÕÚÇ\s]/u', '', $pesquisa);

try {

    if (!empty($pesquisa)) {

        // PESQUISA com imagem
        $pesquisa_param = '%' . $pesquisa . '%';

        $stmt = $conexao->prepare("
            SELECT id_brs, nome_social, endereco, foto
            FROM barbearias
            WHERE nome_social LIKE ? OR endereco LIKE ?
            ORDER BY nome_social ASC
        ");
        $stmt->execute([$pesquisa_param, $pesquisa_param]);
        $barbearias = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } else {

        // LISTA TODAS
        $stmt = $conexao->query("
            SELECT id_brs, nome_social, endereco, foto
            FROM barbearias
            ORDER BY nome_social ASC
        ");
        $barbearias = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (PDOException $e) {
    $barbearias = [];
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAMMP - Barbearias Próximas de você</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
</head>

<body>

    <?php include 'view/sidebar.php'; ?>

    <div class="content-area">

        <header class="page-header">

            <?php if (!$is_logged_in): ?>
                <div class="auth-buttons">
                    <a href="view/login_user.php" class="btn-login">Entrar</a>
                    <a href="view/cadastro_user.php" class="btn-register">Cadastrar</a>
                </div>
            <?php else: ?>
                <div class="auth-buttons">
                    <a href="view/perfil.php" class="btn-login">Meu Perfil</a>
                </div>
            <?php endif; ?>

            <div class="header-content">
                <h1>Barbearias Próximas</h1>
                <p>Seu estilo começa aqui. Explore os melhores cortes da cidade!</p>

                <form method="GET">
                    <div class="search-bar">
                        <input type="text" placeholder="Pesquisar..." name="q"
                            value="<?= htmlspecialchars($pesquisa) ?>">
                        <button type="submit">Buscar</button>
                    </div>
                </form>
            </div>
        </header>

        <main class="container">

            <h2 class="section-title">Barbearias em Destaque</h2>

            <section class="barber-list">

                <?php if (!empty($barbearias)): ?>

                    <?php foreach ($barbearias as $barb): ?>

                        <?php
                        $id = htmlspecialchars($barb['id_brs']);
                        
                        // Caminho da imagem
                        if (!empty($barb['foto'])) {
                            $img = PATH_IMG_BARBEARIA . $barb['foto'];
                        } else {
                            $img = PATH_IMG_BARBEARIA . "sem_imagem.png";
                        }
                        ?>

                        <a href="<?= BASE_URL ?>/barbearia.php?id_brs=<?= $id ?>" 
                           class="barber-card" 
                           data-barber-id="<?= $id ?>">

                            <div class="favorite-toggle"></div>

                            <img class="card-image"
                                 src="<?= htmlspecialchars($img) ?>"
                                 alt="<?= htmlspecialchars($barb['nome_social']) ?>">

                            <div class="card-info">
                                <h3 class="card-title"><?= htmlspecialchars($barb['nome_social']) ?></h3>
                                <p class="card-address"><?= htmlspecialchars($barb['endereco']) ?></p>
                                <div class="card-details">
                                    <span class="rating">Saiba mais</span>
                                </div>
                            </div>

                        </a>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="no-results">Nenhuma barbearia encontrada.</p>

                <?php endif; ?>

            </section>

        </main>

    </div>

    <script>
document.addEventListener('DOMContentLoaded', () => {

    function getFavoritos() {
        try {
            return JSON.parse(localStorage.getItem("idbrs")) || [];
        } catch {
            return [];
        }
    }

    function salvarFavoritos(arr) {
        localStorage.setItem("idbrs", JSON.stringify(arr));
    }
    
    // ==========================================================
    // NOVA FUNÇÃO: Marca os favoritos ao carregar a página
    // ==========================================================
    function iniciarFavoritos() {
        const favoritos = getFavoritos();
        
        favoritos.forEach(barberId => {
            // Usa o ID salvo para encontrar o cartão da barbearia
            const card = document.querySelector(`.barber-card[data-barber-id="${barberId}"]`);
            
            if (card) {
                // Encontra o botão de toggle dentro do cartão
                const toggle = card.querySelector('.favorite-toggle');
                
                // Adiciona a classe 'is-favorite' para marcá-lo
                if (toggle) {
                    toggle.classList.add('is-favorite');
                }
            }
        });
    }

    // CHAMADA DA NOVA FUNÇÃO para executar a marcação
    iniciarFavoritos();
    // ==========================================================

    document.querySelectorAll('.favorite-toggle').forEach(toggle => {

        toggle.addEventListener('click', event => {
            event.preventDefault();
            event.stopPropagation();

            const card = toggle.closest('.barber-card');
            const barberId = card.getAttribute('data-barber-id');

            const isFavorite = toggle.classList.contains('is-favorite');
            const action = isFavorite ? 'remove' : 'add';

            toggle.classList.toggle('is-favorite');
            console.log(action);

            let favoritos = getFavoritos();

            if (action === 'add') {
                // Previne duplicatas antes de adicionar
                if (!favoritos.includes(barberId)) {
                    favoritos.push(barberId);
                    salvarFavoritos(favoritos);
                }
            }

            if (action === 'remove') {
                favoritos = favoritos.filter(id => id != barberId);
                salvarFavoritos(favoritos);
            }
            

            fetch('toggle_favorite.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `barber_id=${barberId}&action=${action}`
            })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'error') {
                    // Desfaz a alteração visual se o servidor retornar erro
                    toggle.classList.toggle('is-favorite'); 
                }
            })
            .catch(() => {});
        });

    });

});
</script>


</body>

</html>
