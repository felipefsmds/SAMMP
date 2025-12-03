<?php

use App\DAO\ProdutoDAO;
use App\DAO\ServicoDAO;

$idsBarbearias = $idsBarbearias ?? [];

$barbeariasMap = [];
foreach ($barbearias as $b) {
    $barbeariasMap[(int)$b['id_brs']] = htmlspecialchars($b['nome_social']);
}

$produtoDAO = new ProdutoDAO($conexao);
$servicoDAO = new ServicoDAO($conexao);

$tipo = $_GET['tipo'] ?? 'servicos'; // Padrão: servicos
$barbearia_id = $_GET['barbearia_id'] ?? 'all'; // Padrão: todas

$idsParaBusca = $idsBarbearias;
if ($barbearia_id !== 'all' && in_array((int)$barbearia_id, $idsBarbearias)) {
    $idsParaBusca = [(int)$barbearia_id];
}



$dados = [];
if ($tipo === 'servicos') {
    $dados = $servicoDAO->buscarServicos($idsParaBusca);
    $titulo = "Relatório de Serviços";
} elseif ($tipo === 'produtos') {
    $dados = $produtoDAO->buscarProdutos($idsParaBusca);
    $titulo = "Relatório de Produtos";
}

?>

<style>
    /* Estilos específicos para o Relatório */
    .relatorio-container {
        padding: 20px;
        background: var(--bg-secondary);
        border-radius: 12px;
        border: 1px solid var(--border-color);
    }

    .relatorio-header {
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border-color);
    }

    .relatorio-header h2 {
        font-size: 1.8rem;
        color: var(--text-primary);
        margin-bottom: 5px;
    }

    .filtro-form {
        display: flex;
        gap: 20px;
        align-items: center;
        margin-bottom: 30px;
        padding: 15px;
        background: var(--bg-card);
        border-radius: 8px;
        border: 1px solid var(--border-color);
    }

    .filtro-form label {
        color: var(--text-secondary);
        font-weight: 500;
    }

    .filtro-form select {
        padding: 8px 12px;
        border-radius: 6px;
        border: 1px solid var(--border-color);
        background: var(--bg-primary);
        color: var(--text-primary);
        font-size: 1rem;
        appearance: none; /* Remove default arrow */
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23A0A0A0'%3E%3Cpath fill-rule='evenodd' d='M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z' clip-rule='evenodd' /%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.5rem center;
        background-size: 1.5em 1.5em;
    }

    .filtro-form button {
        background: var(--accent-gold);
        color: var(--bg-primary);
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .filtro-form button:hover {
        background: var(--accent-gold-hover);
    }

    .tabela-relatorio {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .tabela-relatorio th, .tabela-relatorio td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-primary);
    }

    .tabela-relatorio th {
        background: var(--bg-card);
        color: var(--accent-gold);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.9rem;
    }

    .tabela-relatorio tr:hover {
        background: var(--bg-card);
    }

    .barbearia-tag {
        display: inline-block;
        background: var(--bg-primary);
        color: var(--accent-gold);
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
        border: 1px solid var(--accent-gold);
    }
    
    .empty-state {
        margin-top: 20px;
        padding: 40px;
        text-align: center;
        color: var(--text-secondary);
        background: var(--bg-card);
        border-radius: 12px;
        border: 2px dashed var(--border-color);
    }
</style>

<div class="relatorio-container">
    <div class="relatorio-header">
        <h2><?= $titulo ?></h2>
    </div>

    <form method="GET" class="filtro-form">
        <input type="hidden" name="aba" value="relatorio">
        
        <label for="tipo">Tipo de Item:</label>
        <select name="tipo" id="tipo">
            <option value="servicos" <?= $tipo === 'servicos' ? 'selected' : '' ?>>Serviços</option>
            <option value="produtos" <?= $tipo === 'produtos' ? 'selected' : '' ?>>Produtos</option>
        </select>

        <label for="barbearia_id">Filtrar por Barbearia:</label>
        <select name="barbearia_id" id="barbearia_id">
            <option value="all" <?= $barbearia_id === 'all' ? 'selected' : '' ?>>Todas as Barbearias</option>
            <?php foreach ($barbearias as $b): ?>
                <option value="<?= (int)$b['id_brs'] ?>" <?= (int)$barbearia_id === (int)$b['id_brs'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($b['nome_social']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Filtrar</button>
    </form>

    <?php if (!empty($dados)): ?>
        <table class="tabela-relatorio">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Preço</th>
                    <th>Barbearia</th>
                    <?php if ($tipo === 'produtos'): ?>
                        <th>Estoque</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dados as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nome'] ?? $item['titulo']) ?></td>
                        <td><?= htmlspecialchars($item['descricao'] ?? 'N/A') ?></td>
                        <td>R$ <?= number_format((float)($item['preco'] ?? 0), 2, ',', '.') ?></td>
                        <td>
                            <?php
                            // Assumindo que o item tem um campo 'id_barbearia' ou similar
                            $id_barbearia = (int)($item['id_barbearia'] ?? $item['id_brs'] ?? 0);
                            if (isset($barbeariasMap[$id_barbearia])) {
                                echo "<span class='barbearia-tag'>" . $barbeariasMap[$id_barbearia] . "</span>";
                            } else {
                                echo "N/A";
                            }
                            ?>
                        </td>
                        <?php if ($tipo === 'produtos'): ?>
                            <td><?= htmlspecialchars($item['estoque'] ?? 'N/A') ?></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">
            Nenhum <?= $tipo === 'servicos' ? 'serviço' : 'produto' ?> encontrado para os filtros selecionados.
        </div>
    <?php endif; ?>
</div>
