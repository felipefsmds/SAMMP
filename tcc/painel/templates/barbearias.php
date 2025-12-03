<div class="ca" style="display: flex; justify-content: space-between;">
    <h3>Barbearias cadastradas por você:</h3>
    <div style="background:rgba(203,161,53,0.95);padding:10px; border-radius:6px; align-self:center; ">
        <a style="text-decoration:none; color:black;" href="cadastrobarbearia.php">Cadastrar Barbearia</a>
    </div>
</div>
<?php //var_dump($barbearias); 
?>
<script>
function confirmarExclusao(id) {
    if (confirm('Tem certeza que deseja excluir esta barbearia? Esta ação não pode ser desfeita.')) {
        window.location.href = 'excluirbarbearia.php?id=' + id;
    }
}
</script>

<?php if (is_array($barbearias) && count($barbearias) > 0): ?>
    <?php foreach ($barbearias as $b): ?>

        <div class="card">
            <h3 style="margin:0 0 8px 0"><?= htmlspecialchars($b['nome_social'] ?? 'Sem nome') ?></h3>
            <p style="margin:0 0 8px 0"><?= htmlspecialchars($b['endereco'] ?? '') ?></p>
            <small>DATA: <?= htmlspecialchars($b['data_cadastro']) ?></small>
        <div class="li" style="display:flex; gap:10px;">
            <div style="margin-top:8px">
                <a href="editarbarbearia.php?idbrs=<?= ($b['id_brs']) ?>" style="display:inline-block;padding:6px 10px;background:rgba(203,161,53,0.95);color:#07102a;border-radius:6px;text-decoration:none">Editar</a>
            </div>
            <div style="margin-top:8px">
                <a href="cadastroservico.php?idbrs=<?= ($b['id_brs']) ?>" style="display:inline-block;padding:6px 10px;background:rgba(203,161,53,0.95);color:#07102a;border-radius:6px;text-decoration:none">Cadastrar Serviço</a>
            </div>
            <div style="margin-top:8px">
                <a href="#" onclick="confirmarExclusao(<?= $b['id_brs'] ?>)" style="display:inline-block;padding:6px 10px;background:#dc3545;color:white;border-radius:6px;text-decoration:none">Excluir</a>
            </div>
        </div>
            
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="card">Nenhuma barbearia encontrada. <a href="cadastrobarbearia.php" style="color:var(--accent)">Cadastre uma agora</a>.</div>
<?php endif; ?>