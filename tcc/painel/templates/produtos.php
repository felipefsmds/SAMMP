<?php

use App\conexaoDB;
use App\DAO\ProdutoDAO;

$conexao = (new conexaoDB())->getConnection();

// Busca IDs das barbearias
$idsBarbearias = [];
foreach ($barbearias as $b) {
    $idsBarbearias[] = (int)$b['id_brs'];
}

$produtoDAO = new ProdutoDAO($conexao);
$produtos = $produtoDAO->buscarProdutos($idsBarbearias);
?>


<style>
    .produtos-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border-color);
    }

    .produtos-header h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .card-produto {
        background: var(--bg-card);
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 15px;
        display: flex;
        gap: 15px;
        align-items: center;
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
    }

    .card-produto:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }

    .produto-imagem-container {
        width: 96px;
        height: 64px;
        flex: 0 0 96px;
        background: var(--bg-secondary);
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--border-color);
    }

    .produto-imagem-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .produto-info {
        flex: 1;
    }

    .produto-info-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 5px;
    }

    .produto-info-top strong {
        color: var(--text-primary);
        font-size: 1.1rem;
        font-weight: 600;
    }

    .produto-preco {
        color: var(--accent-gold);
        font-size: 1.2rem;
        font-weight: 700;
    }

    .produto-descricao {
        color: var(--text-secondary);
        font-size: 0.9rem;
        margin-bottom: 5px;
    }

    .produto-barbearias {
        color: var(--text-muted);
        font-size: 0.85rem;
    }

    .badge-situacao {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 10px;
    }

    .badge-disponivel {
        background: rgba(34, 197, 94, 0.15);
        color: #22c55e;
    }

    .badge-indisponivel {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
    }

    .produto-actions {
        min-width: 160px;
        text-align: right;
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }

    .btn-action {
        padding: 8px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 0.9rem;
        cursor: pointer;
        border: none;
    }

    .btn-edit {
        background: var(--accent-gold);
        color: var(--bg-primary);
    }

    .btn-edit:hover {
        background: var(--accent-gold-hover);
        transform: translateY(-1px);
    }

    .btn-remove {
        background: #dc2626;
        color: #fff;
    }

    .btn-remove:hover {
        background: #b91c1c;
        transform: translateY(-1px);
    }

    .btn-action svg {
        width: 16px;
        height: 16px;
    }

    .empty-state {
        margin-top: 20px;
        padding: 40px 20px;
        text-align: center;
        color: var(--text-secondary);
        background: var(--bg-card);
        border-radius: 12px;
        border: 1px dashed var(--border-color);
    }

    .empty-state a {
        color: var(--accent-gold);
        text-decoration: none;
        font-weight: 600;
    }

    .empty-state a:hover {
        text-decoration: underline;
    }

    .fab-button {
        position: fixed;
        right: 30px;
        bottom: 30px;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent-gold) 0%, #B8941F 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--bg-primary);
        text-decoration: none;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.5);
        font-size: 26px;
        z-index: 999;
        transition: all 0.3s ease;
    }

    .fab-button:hover {
        transform: scale(1.05) translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
    }
</style>

<div class="produtos-header">
    <h3>Produtos cadastrados (<?= count($produtos) ?>)</h3>
    <a href="cadastroproduto.php<?= !empty($idsBarbearias) ? '?idbrs=' . urlencode($idsBarbearias[0]) : '' ?>" class="btn-action btn-edit">
        + Novo Produto
    </a>
</div>

<?php if (!empty($produtos)): ?>
    <?php foreach ($produtos as $item): ?>
        <div class="card-produto">
            <div class="produto-imagem-container">
                <?php if (!empty($item['imagem'])): ?>
                    <img src="<?= BASE_URL . htmlspecialchars($item['imagem']) ?>"
                        alt="<?= htmlspecialchars($item['nome']) ?>">
                <?php else: ?>
                    <div style="color:var(--text-muted); font-size: 0.7rem; text-align: center;">
                        Sem<br>imagem
                    </div>
                <?php endif; ?>
            </div>


            <div class="produto-info">
                <div class="produto-info-top">
                    <div>
                        <strong><?= htmlspecialchars($item['nome']) ?></strong>

                        <span class="badge-situacao <?= ($item['situacao'] == 1) ? 'badge-disponivel' : 'badge-indisponivel' ?>">
                            <?= ($item['situacao'] == 1) ? 'Disponível' : 'Indisponível' ?>
                        </span>
                    </div>

                    <span class="produto-preco">
                        R$ <?= number_format((float)($item['preco'] ?? 0), 2, ',', '.') ?>
                    </span>
                </div>

                <?php if (!empty($item['descricao'])): ?>
                    <div class="produto-descricao">
                        <?= htmlspecialchars($item['descricao']) ?>
                    </div>
                <?php endif; ?>

                <div class="produto-barbearias">
                    📍 <?= htmlspecialchars($item['barbearias'] ?? 'Sem barbearia associada') ?>
                </div>
            </div>


            <div class="produto-actions">
                <a href="editarproduto.php?id=<?= $item['id_pdt'] ?>" class="btn-action btn-edit" title="Editar produto">
                    Editar
                </a>

                <button
                    onclick="if(confirm('Tem certeza que deseja remover este produto?')) window.location.href='remover_produto.php?id=<?= $item['id_pdt'] ?>'"
                    class="btn-action btn-remove"
                    title="Remover produto">
                    Remover
                </button>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="empty-state">
        <p style="font-size: 2rem; margin-bottom: 10px;">📦</p>
        <p style="font-size: 1.1rem; margin-bottom: 10px;">Nenhum produto cadastrado</p>
        <p>Comece adicionando produtos para suas barbearias. <a href="cadastroproduto.php<?= !empty($idsBarbearias) ? '?idbrs=' . urlencode($idsBarbearias[0]) : '' ?>">Cadastrar agora</a></p>
    </div>
<?php endif; ?>

<a
    href="cadastroproduto.php<?= !empty($idsBarbearias) ? '?idbrs=' . urlencode($idsBarbearias[0]) : '' ?>"
    title="Cadastrar novo produto"
    aria-label="Cadastrar novo produto"
    class="fab-button">
    +
</a>