<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';

use App\conexaoDB;
use PgSql\Lob;



$conexao = (new conexaoDB())->getConnection();

const SERVICE_DURATION_MINUTES = 30; // Duração mínima que o serviço leva
const BUFFER_MINUTES = 10;          // Buffer (Intervalo de segurança)
const TOTAL_SLOT_MINUTES = SERVICE_DURATION_MINUTES + BUFFER_MINUTES; 

$message = '';
$nome_cliente = '';
$telefone_cliente = '';
$email_cliente = '';
$id_serv = '';
$data_hora = '';


function findNextAvailableSlot(PDO $conexao, int $id_brs): ?string {
    try {
        $stmt = $conexao->prepare("
            SELECT data_hora 
            FROM agendamentos 
            WHERE id_brs = ? AND status != 'cancelado'
            ORDER BY data_hora ASC
        ");
        $stmt->execute([$id_brs]);
        $agendamentos = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

        $now = new DateTime();
        
        $next_available = $now;
        
        
        foreach ($agendamentos as $scheduled_dt_str) {
            $scheduled_dt = new DateTime($scheduled_dt_str);
            
            $scheduled_end = clone $scheduled_dt;
            $scheduled_end->modify('+' . TOTAL_SLOT_MINUTES . ' minutes');
            
            if ($next_available < $scheduled_end) {
                $next_available = $scheduled_end;
            }
        }
      
        return $next_available->format('Y-m-d\TH:i');

    } catch (Exception $e) {
        error_log("Erro ao buscar horários disponíveis: " . $e->getMessage());
        return null; // Retorna null em caso de erro
    }
}


if(!isset($_SESSION['id_usu']) or empty($_SESSION['id_usu'])){
    // Usuário não logado
    echo "<script>alert('Por favor, faça login para agendar um serviço.');</script>";
    echo "<script>location.href = '../view/login_user.php';</script>";
    exit();
}

$id_brs = $_GET['id_brs'] ?? $_SESSION['barbearia_selecionada'] ?? null;


if (empty($id_brs)) {
    // Se não houver ID da barbearia, redireciona ou exibe erro.
    $message = 'Erro: ID da Barbearia não fornecido. Por favor, acesse a página a partir do painel da barbearia.';
    $barbearia_nome = 'Barbearia Desconhecida';
    $todosServicos = [];
} else {
    try {
        $brsStmt = $conexao->prepare("SELECT nome_social FROM barbearias WHERE id_brs = ? LIMIT 1");
        $brsStmt->execute([$id_brs]);
        $barbearia = $brsStmt->fetch(PDO::FETCH_ASSOC);
        $barbearia_nome = $barbearia['nome_social'] ?? 'Barbearia Selecionada';

        // Busca os IDs dos serviços associados a esta barbearia
        $servIdsStmt = $conexao->prepare("SELECT id_serv FROM servicos_barbearias WHERE id_brs = ?");
        $servIdsStmt->execute([$id_brs]);
        $servico_ids = $servIdsStmt->fetchAll(PDO::FETCH_COLUMN, 0);

        $todosServicos = [];
        if (!empty($servico_ids)) {
            // Busca os dados dos serviços na tabela 'servico'
            $placeholders = implode(',', array_fill(0, count($servico_ids), '?'));
            $servStmt = $conexao->prepare("SELECT id_serv, nome, preco FROM servicos WHERE id_serv IN ({$placeholders}) ORDER BY nome ASC");
            $servStmt->execute($servico_ids);
            $todosServicos = $servStmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (Exception $e) {
        $message = 'Erro ao carregar dados da barbearia ou serviços: ' . $e->getMessage();
        $barbearia_nome = 'Barbearia Desconhecida';
        $todosServicos = [];
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($id_brs)) {
    $nome_cliente = trim($_POST['nome_cliente'] ?? '');
    $telefone_cliente = trim($_POST['telefone_cliente'] ?? '');
    $email_cliente = trim($_POST['email_cliente'] ?? '');
    $id_serv = $_POST['id_serv'] ?? '';
    $data_hora = $_POST['data_hora'] ?? ''; // Ex: 2025-11-30T10:00

    
    $id_serv_int = (empty($id_serv) || $id_serv === 'null') ? null : intval($id_serv);

    // Validações mínimas
    if (empty($nome_cliente) || empty($telefone_cliente) || empty($email_cliente) || empty($data_hora) || $id_serv_int === null) {
        $message = 'Preencha todos os campos obrigatórios (Nome, Telefone, E-mail, Serviço e Data/Hora).';
    } else {
        try {
            // Converte a string data/hora do POST para objeto DateTime
            // Adiciona ":00" para segundos e substitui 'T' por espaço para o formato SQL
            $data_hora_sql = str_replace('T', ' ', $data_hora) . ':00';
            $agendamento_dt = new DateTime($data_hora_sql);
            
            
            
            // Define o período que o NOVO agendamento ocuparia:
            // Início do slot: data_hora escolhida
            $slot_start = $agendamento_dt; 
            // Fim do slot: data_hora escolhida + 75 minutos (30 min serv + 45 min buffer)
            $slot_end = clone $slot_start;
            $slot_end->modify('+' . TOTAL_SLOT_MINUTES . ' minutes');

            // 1. Verifica se o horário escolhido está no passado
            $now = new DateTime();
            if ($slot_start < $now) {
                $message = '❌ Não é possível agendar um horário no passado.';
            } else {

                // 2. Verifica CONFLITO no Banco de Dados (Qualquer agendamento que se sobreponha)
                // Usamos a função DATE_ADD do MySQL para calcular o final do agendamento existente.
                $conflict_check_sql = "
                    SELECT data_hora 
                    FROM agendamentos 
                    WHERE id_brs = :id_brs 
                      AND status != 'cancelado' 
                      AND (
                            -- O agendamento existente começa ANTES do final do nosso slot E
                            -- O agendamento existente (com o buffer) termina DEPOIS do início do nosso slot.
                            -- (Agendamento existente não começa após o nosso slot E não termina antes do nosso slot)
                            data_hora < :slot_end_str 
                            AND DATE_ADD(data_hora, INTERVAL " . TOTAL_SLOT_MINUTES . " MINUTE) > :slot_start_str
                      )
                    LIMIT 1
                ";
                
                $conflict_stmt = $conexao->prepare($conflict_check_sql);
                $conflict_stmt->bindValue(':id_brs', $id_brs, PDO::PARAM_INT);
                $conflict_stmt->bindValue(':slot_start_str', $slot_start->format('Y-m-d H:i:s'));
                $conflict_stmt->bindValue(':slot_end_str', $slot_end->format('Y-m-d H:i:s'));
                $conflict_stmt->execute();

                if ($conflict_stmt->rowCount() > 0) {
                    // CONFLITO ENCONTRADO! 
                    $message = '❌ O horário selecionado ('. $agendamento_dt->format('d/m/Y \à\s H:i') .') já está **reservado** ou não possui o intervalo de '. BUFFER_MINUTES .' minutos necessário.';
                    
                    // Sugere o próximo horário livre
                    $next_slot_str = findNextAvailableSlot($conexao, $id_brs);
                    if ($next_slot_str) {
                        // Formata a data para exibir para o usuário (ex: 30/11/2025 às 10:15)
                        $next_dt = new DateTime(str_replace('T', ' ', $next_slot_str) . ':00');
                        $message .= '<br>O próximo intervalo disponível é a partir de **' . $next_dt->format('d/m/Y \à\s H:i') . '**';
                    } else {
                        $message .= '<br>Não foi possível sugerir o próximo horário livre.';
                    }
                    
                } else {
                    
                    
                    $id_usu = $_SESSION['id_usu'];
                    
                    // Servico textual como fallback: busca nome do serviço selecionado
                    $servico_text = null;
                    foreach ($todosServicos as $s) {
                        if ($s['id_serv'] == $id_serv_int) {
                            $servico_text = $s['nome'];
                            break;
                        }
                    }
                    
                    $sql = "INSERT INTO agendamentos (id_usu, id_brs, id_serv, data_hora, servico, status, nome_cliente, telefone_cliente) 
                            VALUES (:id_usu, :id_brs, :id_serv, :data_hora, :servico, :status, :nome_cliente, :telefone_cliente)";
                    $ins = $conexao->prepare($sql);
                    
                    $ins->bindValue(':id_usu', $id_usu, PDO::PARAM_INT);
                    $ins->bindValue(':id_brs', $id_brs, PDO::PARAM_INT); 
                    $ins->bindValue(':id_serv', $id_serv_int, PDO::PARAM_INT);
                    $ins->bindValue(':nome_cliente', $nome_cliente);
                    $ins->bindValue(':telefone_cliente', $telefone_cliente);
                    $ins->bindValue(':data_hora', $data_hora_sql); // Usa a data/hora formatada
                    $ins->bindValue(':servico', $servico_text);
                    $ins->bindValue(':status', 'pendente');
                    
                    $ins->execute();

                    $message = '✅ Agendamento criado com sucesso!';
                    
                    // Limpa campos após sucesso
                    $email_cliente = '';
                    $id_serv = '';
                    $data_hora = '';
                    $nome_cliente = '';
                    $telefone_cliente = '';

                    // Redireciona após sucesso para evitar reenvio do formulário
                    header("Location: ../barbearia.php?id_brs=" . urlencode($id_brs)); 
                    exit(); 
                } // Fim da verificação de conflito
            } // Fim da verificação de passado

        } catch (\PDOException $e) {
            $message = '❌ Erro no Banco de Dados: ' . $e->getMessage();
        } catch (Exception $e) {
            $message = '❌ Erro ao criar agendamento: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Novo Agendamento - <?= htmlspecialchars($barbearia_nome) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Cormorant+Garamond:wght@300;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Variáveis e CSS para o Tema Escuro/Claro (Mantido) */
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
            --error-color: #DC2626;
            --success-color: #10B981;
            --input-bg: #13171F;
            --input-border: #2A2F3E;
            --glass-bg: rgba(26, 31, 46, 0.8);
            --font-heading: 'Cormorant Garamond', serif;
            --font-primary: 'Poppins', sans-serif;
        }

        .light-theme {
            --bg-primary: #F0F2F5;
            --bg-secondary: #FFFFFF;
            --bg-card: #F9FAFB;
            --accent-gold: #B8860B;
            --accent-gold-hover: #9e730c;
            --text-primary: #1F2937;
            --text-secondary: #6B7280;
            --border-color: #E5E7EB;
            --shadow-color: rgba(0, 0, 0, 0.1);
            --error-color: #DC2626;
            --success-color: #10B981;
            --input-bg: #FFFFFF;
            --input-border: #D1D5DB;
            --glass-bg: rgba(255, 255, 255, 0.9);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-primary);
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: background-color 0.3s, color 0.3s;
            position: relative;
        }

        .container {
            max-width: 450px;
            width: 90%;
            margin: 24px auto;
        }

        .glass-effect {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 15px;
            border: 1px solid var(--accent-gold);
            box-shadow: 0 10px 40px var(--shadow-color);
        }

        h1 {
            font-family: var(--font-heading);
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--accent-gold);
            margin-bottom: 5px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 3px;
            text-shadow: 0 0 5px rgba(212, 175, 55, 0.5);
        }
        
        .barbearia-info {
            text-align: center;
            color: var(--text-secondary);
            margin-bottom: 30px;
            font-size: 1.1rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 15px;
            font-style: italic;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 6px;
            color: var(--text-primary);
            font-weight: 600;
            font-size: 1rem;
        }

        input, select {
            width: 100%;
            padding: 14px;
            border-radius: 8px;
            border: 1px solid var(--input-border);
            background: var(--input-bg);
            color: var(--text-primary);
            font-size: 1rem;
            transition: border-color 0.3s, background-color 0.3s;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }
        
        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23A0A0A0'%3E%3Cpath fill-rule='evenodd' d='M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z' clip-rule='evenodd' /%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        input:focus, select:focus {
            border-color: var(--accent-gold);
            box-shadow: 0 0 8px rgba(212, 175, 55, 0.6);
            outline: none;
        }
        
        input[type="datetime-local"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            opacity: 0.7;
            cursor: pointer;
        }
        .light-theme input[type="datetime-local"]::-webkit-calendar-picker-indicator {
            filter: none;
        }

        .actions {
            margin-top: 30px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .btn {
            padding: 14px 30px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
        }

        .btn-primary {
            background: var(--accent-gold);
            color: var(--bg-primary);
            box-shadow: 0 4px 10px rgba(212, 175, 55, 0.4);
        }

        .btn-primary:hover {
            background: var(--accent-gold-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(212, 175, 55, 0.6);
        }
        
        /* Estilos de Alerta */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            line-height: 1.4;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .alert-success {
            background-color: #1a473a;
            color: var(--success-color);
            border: 1px solid var(--success-color);
        }
        .light-theme .alert-success {
            background-color: #E6FFFA;
            color: #10B981;
            border: 1px solid #10B981;
        }

        .alert-error {
            background-color: #471b1b;
            color: var(--error-color);
            border: 1px solid var(--error-color);
        }
        .light-theme .alert-error {
            background-color: #FEE2E2;
            color: #DC2626;
            border: 1px solid #DC2626;
        }

        /* Botão Voltar e Tema */
        .btn-voltar {
            position: absolute;
            top: 20px;
            left: 20px;
            color: var(--text-primary);
            font-size: 1.5rem;
            padding: 10px;
            border-radius: 50%;
            background-color: var(--glass-bg);
            backdrop-filter: blur(5px);
            text-decoration: none;
            transition: color 0.3s, background-color 0.3s;
            z-index: 10;
        }
        .btn-voltar:hover {
            color: var(--accent-gold);
            background-color: rgba(26, 31, 46, 0.9);
        }

        #theme-toggle {
            position: absolute;
            top: 20px;
            right: 20px;
            cursor: pointer;
            font-size: 1.5rem;
            color: var(--text-secondary);
            padding: 10px;
            border-radius: 50%;
            background-color: var(--glass-bg);
            backdrop-filter: blur(5px);
            transition: color 0.3s, background-color 0.3s;
            z-index: 10;
        }
        #theme-toggle:hover {
            color: var(--text-primary);
            background-color: rgba(26, 31, 46, 0.9);
        }
        
    </style>
</head>
<body>
    <a href="javascript:history.back()" class="btn-voltar" title="Voltar">
        <i class="fas fa-arrow-left"></i>
    </a>

    <div id="theme-toggle">
        <i class="fas fa-sun" style="display: none;"></i>
        <i class="fas fa-moon" style="display: none;"></i>
    </div>

    <div class="container">
        <div class="glass-effect">
            <h1>Agendamento</h1>
            <p class="barbearia-info">Para: **<?= htmlspecialchars($barbearia_nome) ?>**</p>
            
            <?php if ($message): ?>
                <div class="alert <?= strpos($message, '✅') !== false ? 'alert-success' : 'alert-error' ?>">
                    <i class="fas <?= strpos($message, '✅') !== false ? 'fa-check-circle' : 'fa-exclamation-triangle' ?>"></i>
                    <?= $message ?> 
                </div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="id_brs" value="<?= htmlspecialchars($id_brs) ?>">

                <label for="nome_cliente">Nome Completo</label>
        <input type="text" id="nome_cliente" name="nome_cliente" value="<?= htmlspecialchars($nome_cliente) ?>" placeholder="Seu Nome Completo" required>
        
        <label for="telefone_cliente">Telefone (WhatsApp)</label>
        <input type="tel" id="telefone_cliente" name="telefone_cliente" value="<?= htmlspecialchars($telefone_cliente) ?>" placeholder="(99) 99999-9999" required>
        
        <label for="email_cliente">E-mail</label>
                <input id="email_cliente" name="email_cliente" type="email" placeholder="email@exemplo.com" value="<?= htmlspecialchars($email_cliente) ?>" required />

                <label for="id_serv">Serviço</label>
                <select id="id_serv" name="id_serv" required>
                    <option value="">-- Selecione o Serviço --</option>
                    <?php if (!empty($todosServicos)): ?>
                        <?php foreach ($todosServicos as $s): ?>
                            <option value="<?= $s['id_serv'] ?>" <?= (intval($id_serv) === intval($s['id_serv'])) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s['nome']) ?> (R$ <?= number_format($s['preco'] ?? 0,2,',','.') ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                            <option value="" disabled>Nenhum serviço encontrado. (Verifique a tabela 'servicos')</option>
                    <?php endif; ?>
                </select>

                <label for="data_hora">Data e Hora</label>
                <input id="data_hora" name="data_hora" type="datetime-local" value="<?= htmlspecialchars($data_hora) ?>" required />

                <div class="actions">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-calendar-plus"></i>
                        Criar Agendamento
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Lógica de Tema Claro/Escuro (Mantida)
        const toggle = document.getElementById('theme-toggle');
        const sunIcon = toggle.querySelector('.fa-sun');
        const moonIcon = toggle.querySelector('.fa-moon');
        const currentTheme = localStorage.getItem('theme');

        function applyTheme(theme) {
            if (theme === 'light') {
                document.body.classList.add('light-theme');
                sunIcon.style.display = 'inline-block';
                moonIcon.style.display = 'none';
            } else {
                document.body.classList.remove('light-theme');
                sunIcon.style.display = 'none';
                moonIcon.style.display = 'inline-block';
            }
        }

        // 1. Aplica o tema salvo ou a preferência do sistema
        if (currentTheme) {
            applyTheme(currentTheme);
        } else if (window.matchMedia('(prefers-color-scheme: light)').matches) {
            applyTheme('light');
        } else {
            applyTheme('dark');
        }

        // 2. Alterna o tema ao clicar
        toggle.addEventListener('click', () => {
            const isLight = document.body.classList.contains('light-theme');
            const newTheme = isLight ? 'dark' : 'light';
            localStorage.setItem('theme', newTheme);
            applyTheme(newTheme);
        });

        // Define o min da data/hora para o dia atual (Melhora UX)
        const now = new Date();
        const offset = now.getTimezoneOffset() * 60000;
        const localIsoString = new Date(now.getTime() - offset).toISOString().slice(0, 16);
        document.getElementById('data_hora').min = localIsoString;
    </script>
</body>
</html>