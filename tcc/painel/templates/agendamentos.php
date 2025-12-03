<?php

require '../vendor/autoload.php';
require_once '../config/config.php';

use App\conexaoDB;
use App\DAO\AgendamentoDAO;
use App\DAO\barbeariaDAO;

$conexao = (new conexaoDB())->getConnection();

if (!isset($_SESSION['barbeiro_id'])) {
    echo '<div class="card" style="padding: 15px; background: #333;">Acesso restrito. Faça login como barbeiro.</div>';
    return;
}

$barbeiroId = $_SESSION['barbeiro_id'];

$barbeariaDAO = new barbeariaDAO($conexao);
$agendamentoDAO = new AgendamentoDAO($conexao);

// Barbearias do barbeiro logado
$barbearias = $barbeariaDAO->buscarBarbeariaPorBarbeiro($barbeiroId);

// Se não tiver barbearias, para aqui
if (!$barbearias) {
    echo '<div class="card" style="padding: 15px; background: #333;">Nenhuma barbearia vinculada a este barbeiro.</div>';
    return;
}

/* Lê a barbearia escolhida no SELECT */
$barbeariaSelecionada = isset($_POST['id_brs']) ? intval($_POST['id_brs']) : 0;

/* Filtro */
$filtroSQL = "";
$filtroParams = [];

if ($barbeariaSelecionada > 0) {
    $filtroSQL = " AND id_brs = ? ";
    $filtroParams[] = $barbeariaSelecionada;
}

/* Consulta */
try {
    $sql = "SELECT 
                id_agendamento,
                id_brs,
                id_serv,
                data_hora,
                servico,
                status,
                nome_cliente,
                telefone_cliente
            FROM agendamentos
            WHERE id_brs IN (SELECT id_brs FROM barbearias WHERE id_bar = ?)
            $filtroSQL
            ORDER BY data_hora DESC";

    $params = array_merge([$barbeiroId], $filtroParams);

    $stmt = $conexao->prepare($sql);
    $stmt->execute($params);

    $agendamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (\PDOException $e) {
    echo '<div class="card" style="padding: 15px; background: #550000; color: #ffcccc;">Erro ao carregar agendamentos.</div>';
    return;
}

function formatarDataHora($dataHora) {
    $dt = new DateTime($dataHora);
    return $dt->format('d/m/Y H:i');
}

?>


<style>
.card {
    background: #1e1e2d;
    border-radius: 8px;
    padding: 20px;
    color: white;
    border-left: 5px solid #B8860B;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-weight: 600;
    font-size: 0.85em;
}

.status-pendente { background: #5c4300; color: #ffb700; }
.status-confirmado { background: #0b530b; color: #5cb85c; }
.status-cancelado { background: #6a0000; color: #ff5050; }

.action-link {
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 600;
    border: none;
    cursor: pointer;
}

/* MODAL */
.modal-bg {
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.7);
    justify-content:center;
    align-items:center;
    z-index:9999;
}

.modal {
    background:#1e1e2d;
    padding:25px;
    border-radius:12px;
    width:340px;
    text-align:center;
    color:white;
    box-shadow:0 0 15px rgba(0,0,0,0.5);
}

.modal button {
    padding:10px 18px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    margin-top:15px;
    font-weight:bold;
}

.btn-ok { background:#B8860B; color:#000; }
.btn-cancel { background:#a52a2a; color:white; }
</style>

<!-- SELECT DA BARBEARIA -->
<form method="POST" style="margin-bottom:20px;">
    <label style="color:white;font-weight:bold;">Selecionar Barbearia:</label>
    <select name="id_brs" onchange="this.form.submit()" 
        style="padding:8px;border-radius:6px;border:none;margin-left:10px;">
        <option value="0">Mostrar todas</option>

        <?php foreach ($barbearias as $b): ?>
            <option value="<?= $b['id_brs'] ?>" 
                <?= $barbeariaSelecionada == $b['id_brs'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($b['nome_social']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>


<div class="ca" style="color:white;">
    <h3>📅 Agendamentos</h3>
</div>

<?php if (!$agendamentos): ?>
    <div class="card">Nenhum agendamento encontrado.</div>

<?php else: ?>
    <div style="display:flex;flex-direction:column;gap:15px;">
        <?php foreach ($agendamentos as $a): ?>
            <?php $status_class = 'status-' . strtolower($a['status']); ?>

            <div class="card" style="display:flex;justify-content:space-between;align-items:center;">
                
                <div>
                    <strong style="font-size:17px;">
                        <?= htmlspecialchars($a['nome_cliente']) ?>
                    </strong>

                    <div style="color:#ccc;margin-top:6px;">
                        Tel: <?= htmlspecialchars($a['telefone_cliente'] ?? 'Não informado') ?>
                    </div>

                    <div style="color:#bbb;margin-top:6px;">
                        Serviço: <strong><?= htmlspecialchars($a['servico']) ?></strong>
                    </div>

                    <div style="color:#888;margin-top:6px;font-size:0.8em;">
                        Barbearia #<?= $a['id_brs'] ?>
                    </div>
                </div>

                <div style="text-align:right;">
                    <div style="font-weight:700;color:#B8860B;font-size:1.1em;">
                        <?= formatarDataHora($a['data_hora']) ?>
                    </div>

                    <div style="margin-top:10px;">
                        Status:
                        <span class="status-badge <?= $status_class ?>">
                            <?= htmlspecialchars($a['status']) ?>
                        </span>
                    </div>

                    <div style="margin-top:12px;">
                        <?php if ($a['status'] === 'pendente'): ?>
                            <button onclick="abrirModal('confirmar', <?= $a['id_agendamento'] ?>)" 
                                class="action-link"
                                style="background:#CBA135;color:#000;">
                                Confirmar
                            </button>
                        <?php endif; ?>

                        <?php if ($a['status'] !== 'cancelado'): ?>
                            <button onclick="abrirModal('cancelar', <?= $a['id_agendamento'] ?>)"
                                class="action-link"
                                style="background:#a52a2a;color:#fff;">
                                Cancelar
                            </button>
                        <?php endif; ?>
                    </div>

                </div>
            </div>

        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- MODAL -->
<div id="modal-bg" class="modal-bg">
    <div class="modal">
        <h3 id="modal-title">Confirmar ação?</h3>

        <button class="btn-ok" onclick="executarAcao()">Sim</button>
        <button class="btn-cancel" onclick="fecharModal()">Não</button>
    </div>
</div>

<script>
let acao = '';
let idAg = '';

function abrirModal(tipo, id) {
    acao = tipo;
    idAg = id;

    document.getElementById('modal-title').innerHTML =
        tipo === 'confirmar'
        ? 'Deseja confirmar este agendamento?'
        : 'Deseja cancelar este agendamento?';

    document.getElementById('modal-bg').style.display = 'flex';
}

function fecharModal() {
    document.getElementById('modal-bg').style.display = 'none';
}

function executarAcao() {
    fetch("agendamento_acao.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "acao=" + acao + "&id=" + idAg
    })
    .then(r => r.text())
    .then(res => {
        alert(res);
        location.reload();
    });

    fecharModal();
}
</script>
