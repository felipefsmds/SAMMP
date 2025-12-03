<?php


$idsBarbearias = [];
foreach ($barbearias as $b) {
    if (!empty($b['id_brs'])) $idsBarbearias[] = (int)$b['id_brs'];
}

$dadosServico = [];
if (count($idsBarbearias) > 0) {
    // 1. Busca IDs dos serviços vinculados às barbearias do barbeiro
    $placeholders = implode(',', array_fill(0, count($idsBarbearias), '?'));
    $stmt = $conexao->prepare("SELECT DISTINCT id_serv FROM servicos_barbearias WHERE id_brs IN ($placeholders)");
    $stmt->execute($idsBarbearias);
    $servicos_barbeiros = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

    if (!empty($servicos_barbeiros)) {
        // 2. Busca dados dos serviços (nome, descricao, preco)
        $place = implode(',', array_fill(0, count($servicos_barbeiros), '?'));
        // CORREÇÃO: Usando 'servicos' como nome da tabela, mas em sistemas anteriores pode ser 'servico'
        $sstmt = $conexao->prepare("SELECT id_serv, nome, descricao, preco FROM servicos WHERE id_serv IN ($place) ORDER BY nome ASC");
        $sstmt->execute($servicos_barbeiros);
        $dadosServico = $sstmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// 3. Monta mapa serviço => barbearias (nomes e IDs)
$servicosMap = [];
$servicosMapIds = [];
if (!empty($dadosServico)) {
    $serviceIds = array_column($dadosServico, 'id_serv');
    $placeS = implode(',', array_fill(0, count($serviceIds), '?'));
    $mstmt = $conexao->prepare("SELECT sb.id_serv, b.id_brs, b.nome_social FROM servicos_barbearias sb JOIN barbearias b ON sb.id_brs = b.id_brs WHERE sb.id_serv IN ($placeS) ORDER BY b.nome_social ASC");
    $mstmt->execute($serviceIds);
    $rows = $mstmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as $r) {
        $sid = $r['id_serv'];
        if (!isset($servicosMap[$sid])) $servicosMap[$sid] = [];
        if (!isset($servicosMapIds[$sid])) $servicosMapIds[$sid] = [];
        $servicosMap[$sid][] = $r['nome_social'];
        $servicosMapIds[$sid][] = (int)$r['id_brs'];
    }
}


// Variável para determinar o ID da barbearia a ser usado nos links de cadastro/remoção
$defaultBarbeariaId = !empty($idsBarbearias) ? $idsBarbearias[0] : null;

?>

<style>
    /* Variáveis e Estilos base (Mantidos do modelo de Produtos/Serviços) */
    :root {
        --bg-primary: #0A0E1A;
        --bg-secondary: #0F1419;
        --bg-card: #1A1F2E;
        --accent-gold: #D4AF37;
        --accent-gold-hover: #F0C755;
        --text-primary: #F5F5F5;
        --text-secondary: #A0A0A0;
        --border-color: #2A2F3E;
        --shadow-color: rgba(0, 0, 0, 0.5);
        --accent-red: #C41E3A;
        --card-bg-end: #161B28;
    }

    .light-theme {
        --bg-primary: #F0F2F5;
        --bg-secondary: #FFFFFF;
        --bg-card: #F9FAFB;
        --accent-gold: #D4AF37;
        --accent-gold-hover: #B8941F;
        --text-primary: #1F2937;
        --text-secondary: #6B7280;
        --border-color: #E5E7EB;
        --shadow-color: rgba(0, 0, 0, 0.1);
        --accent-red: #DC3545;
        --card-bg-end: #FFFFFF;
    }

    /* Adaptado do modelo de Produtos */
    .servicos-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border-color);
    }

    .servicos-header h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    /* Novo Card de Serviço (unificado com o estilo de Produtos) */
    .card-servico {
        background: var(--bg-card);
        /* Usando cor única, simplificando o linear gradient */
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 15px;
        display: flex;
        /* Para alinhar as informações e ações */
        justify-content: space-between;
        align-items: flex-start;
        /* Alinhar itens ao topo */
        gap: 15px;
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
    }

    .card-servico:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        border-color: var(--accent-gold);
    }

    .servico-info {
        flex: 1;
        /* Ocupa o espaço restante */
    }

    .servico-info strong {
        color: var(--text-primary);
        font-size: 1.1rem;
        font-weight: 600;
        display: block;
        margin-bottom: 4px;
    }

    .servico-descricao {
        color: var(--text-secondary);
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .servico-preco {
        color: var(--accent-gold);
        font-size: 1.2rem;
        font-weight: 700;
        flex-shrink: 0;
        /* Não permite que o preço encolha */
    }

    .info-barbearia {
        font-size: 0.85rem;
        color: var(--text-secondary);
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed var(--border-color);
    }

    .servico-actions {
        min-width: 160px;
        text-align: right;
        display: flex;
        flex-direction: column;
        gap: 8px;
        justify-content: flex-start;
        /* Alinha as ações ao topo */
        margin-top: 4px;
        /* Pequeno ajuste de alinhamento visual */
    }

    /* Estilos de Botão (Mantidos) */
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
        justify-content: center;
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

    /* Estilo do FAB (Floating Action Button) - Mantido */
    .fab-button {
        position: fixed;
        right: 30px;
        bottom: 30px;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent-gold) 0%, var(--accent-gold-hover) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--bg-primary);
        text-decoration: none;
        box-shadow: 0 6px 18px var(--shadow-color);
        font-size: 26px;
        z-index: 999;
        transition: all 0.3s ease;
    }

    .fab-button:hover {
        transform: scale(1.05) translateY(-2px);
        box-shadow: 0 8px 20px var(--shadow-color);
    }
</style>

<div class="servicos-header">
    <h3>Serviços Cadastrados (<?= count($dadosServico) ?>)</h3>
    <?php if ($defaultBarbeariaId): ?>
        <a href="cadastroservico.php?idbrs=<?= urlencode($defaultBarbeariaId) ?>" class="btn-action btn-edit">
            + Novo Serviço
        </a>
    <?php endif; ?>
</div>

<?php if (!empty($dadosServico)): ?>
    <div style="display:flex; flex-direction:column; gap:8px;">
        <?php foreach ($dadosServico as $item):
            $servico_id = $item['id_serv'];
            $barbearias_nomes = $servicosMap[$servico_id] ?? [];
            $barbearias_ids_servico = $servicosMapIds[$servico_id] ?? [];

            // Lógica para determinar o ID de uma barbearia do barbeiro que oferece o serviço
            $allowedId = null;
            foreach ($barbearias_ids_servico as $bid) {
                if (in_array($bid, $idsBarbearias)) {
                    $allowedId = $bid;
                    break;
                }
            }
        ?>
            <div class="card-servico">

                <div class="servico-info">
                    <strong><?= htmlspecialchars($item['nome']) ?></strong>

                    <?php if (!empty($item['descricao'])): ?>
                        <div class="servico-descricao">
                            <?= nl2br(htmlspecialchars($item['descricao'])) ?>
                        </div>
                    <?php endif; ?>

                    <div class="info-barbearia">
                        <span style="font-weight: 600;">📍 Barbearias:</span> <?= htmlspecialchars(implode(', ', $barbearias_nomes) ?: 'Nenhuma') ?>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 15px; flex-shrink: 0;">

                    <span class="servico-preco">
                        R$ <?= number_format((float)$item['preco'], 2, ',', '.') ?>
                    </span>

                    <div class="servico-actions">

                        <a href="editarservico.php?id=<?= urlencode($servico_id) ?>" class="btn-action btn-edit" title="Editar Serviço">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                            Editar
                        </a>

                        <?php if ($allowedId): ?>
                            <button
                                onclick="if(confirm('Tem certeza que deseja remover este serviço de suas barbearias? Esta ação pode desvincular o serviço de todas as suas barbearias. O serviço só será removido do sistema se não estiver vinculado a mais ninguém.')) window.location.href='removerservico.php?id_serv=<?= urlencode($servico_id) ?>&id_brs=<?= urlencode($allowedId) ?>'"
                                class="btn-action btn-remove"
                                title="Remover/Desvincular Serviço">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    <line x1="10" y1="11" x2="10" y2="17"></line>
                                    <line x1="14" y1="11" x2="14" y2="17"></line>
                                </svg>
                                Remover
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty-state">
        <p style="font-size: 2rem; margin-bottom: 10px;">✂️</p>
        <p style="font-size: 1.1rem; margin-bottom: 10px;">Nenhum serviço cadastrado</p>
        <p>Comece adicionando serviços para suas barbearias.
            <?php if ($defaultBarbeariaId): ?>
                <a href="cadastroservico.php?idbrs=<?= urlencode($defaultBarbeariaId) ?>">Cadastrar agora</a>
            <?php else: ?>
                Você precisa cadastrar uma barbearia primeiro.
            <?php endif; ?>
        </p>
    </div>
<?php endif; ?>

<?php if ($defaultBarbeariaId): ?>
    <a
        href="cadastroservico.php?idbrs=<?= urlencode($defaultBarbeariaId) ?>"
        title="Cadastrar novo serviço"
        aria-label="Cadastrar novo serviço"
        class="fab-button">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color: var(--bg-primary);">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
    </a>
<?php endif; ?>