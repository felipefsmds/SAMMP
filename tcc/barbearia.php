<?php
require './vendor/autoload.php';
require 'config/config.php';

use App\conexaoDB;

$conexao = (new conexaoDB())->getConnection();

$idBrs = isset($_GET['id_brs']) ? intval($_GET['id_brs']) : 0;
if ($idBrs <= 0) {
    echo 'Barbearia inválida.';
    exit;
}

$painel = [];
$servicos = [];
$barbearia = [];
try {
    // Buscar dados da barbearia
    $fb = $conexao->prepare("
    SELECT id_brs, id_bar, nome_social, razao_social, cnpj, cep, endereco, cidade, estado, data_cadastro
    FROM barbearias
    WHERE id_brs = ?
    LIMIT 1
");
    $fb->execute([$idBrs]);
    $barbearia = $fb->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $servicos = [];
    $barbearia = "erro";
}
try {

    if (empty($servicos)) {
        $fs = $conexao->prepare("
    SELECT s.id_serv, s.nome, s.descricao, s.preco
    FROM servicos s
    INNER JOIN servicos_barbearias sb ON sb.id_serv = s.id_serv
    WHERE sb.id_brs = ?
    ORDER BY s.nome ASC
");
        $fs->execute([$idBrs]);
        $servicos = $fs->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    // Em caso de erro, as variáveis permanecem como array vazio, o que é seguro.
    $painel = [];
    $servicos = [];
    $barbearia = [];
}

// Preparar nome para exibição (tenta várias colunas comuns)
$displayName = trim((string)($barbearia['nome_social'] ?? $barbearia['nome_barbearia'] ?? $barbearia['razao_social'] ?? $barbearia['nome'] ?? $painel['nome_barbearia'] ?? '')) ?: 'Barbearia';

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($displayName) ?> | Premium Barbershop</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary-color: #B8860B;
            /* Dourado escuro / Old Gold para um toque premium */
            --secondary-color: #0d0d0d;
            /* Fundo principal: Quase preto */
            --accent-dark: #1a1a1a;
            /* Cor de fundo secundária (mais escura) */
            --text-light: #e0e0e0;
            /* Texto claro */
            --text-muted: #999;
            /* Texto sutil */
            --font-primary: 'Montserrat', sans-serif;
            --font-heading: 'Cormorant Garamond', serif;
        }

        /* --- Reset & Base --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-primary);
            background-color: var(--secondary-color);
            color: var(--text-light);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* --- Global Sections --- */
        section {
            padding: 100px 5%;
            /* Aumentei o espaçamento */
            text-align: center;
        }

        h3 {
            font-family: var(--font-heading);
            font-size: 3em;
            margin-bottom: 20px;
            color: var(--primary-color);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 5px;
        }

        h3::after {
            content: '';
            display: block;
            width: 80px;
            height: 2px;
            background-color: var(--primary-color);
            margin: 15px auto 0;
        }

        /* --- Cabeçalho (Header) --- */
        .header {
            background-color: var(--accent-dark);
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
            transition: background-color 0.4s ease;
        }

        .header.scrolled {
            background-color: rgba(13, 13, 13, 0.98);
        }

        .logo h1 {
            font-family: var(--font-heading);
            font-size: 2em;
            letter-spacing: 3px;
            font-weight: 700;
        }

        .logo h1 strong {
            color: var(--primary-color);
        }

        .nav a {
            color: var(--text-light);
            text-decoration: none;
            margin-left: 35px;
            font-weight: 500;
            font-size: 0.95em;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: color 0.3s ease, border-bottom 0.3s ease;
            position: relative;
        }

        .nav a:hover,
        .nav a.active {
            color: var(--primary-color);
        }

        .nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 1px;
            background-color: var(--primary-color);
            transition: width 0.3s ease;
        }

        .nav a:hover::after,
        .nav a.active::after {
            width: 100%;
        }


        .cta-button {
            background-color: var(--primary-color) !important;
            color: var(--secondary-color) !important;
            padding: 10px 20px;
            border-radius: 3px;
            font-weight: 600 !important;
            transition: opacity 0.3s ease;
            box-shadow: 0 0 10px rgba(184, 134, 11, 0.5);
        }

        .cta-button:hover {
            opacity: 0.85;
        }

        .cta-button::after {
            content: none !important;
        }

        /* --- Botões (Global) --- */
        .buttons-container {
            display: flex;
            gap: 25px;
            margin-top: 40px;
            justify-content: center;
            /* Centralizado no Hero */
        }

        .btn {
            text-decoration: none;
            padding: 15px 35px;
            border-radius: 3px;
            font-weight: 600;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-transform: uppercase;
            font-size: 1em;
            letter-spacing: 1px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn.primary {
            background-color: var(--primary-color);
            color: var(--secondary-color);
            border: 2px solid var(--primary-color);
            box-shadow: 0 5px 15px rgba(184, 134, 11, 0.4);
        }

        .btn.secondary {
            background-color: transparent;
            color: var(--text-light);
            border: 2px solid var(--text-muted);
        }

        .btn:hover {
            transform: translateY(-3px);
            opacity: 0.95;
            box-shadow: 0 8px 20px rgba(184, 134, 11, 0.5);
        }

        .btn.secondary:hover {
            transform: translateY(-3px);
            border-color: var(--primary-color);
            box-shadow: 0 8px 20px rgba(184, 134, 11, 0.2);
        }


        /* --- Seção Principal (Hero) --- */
        .hero-section {
            height: 90vh;
            /* Aumentei a altura */
            background: url('https://picsum.photos/1920/1080?random=1&blur=2') no-repeat center center/cover;
            /* **Lembrete: Substitua o link do picsum por uma imagem de barbearia profissional, escura e de alta resolução** */
            display: flex;
            align-items: center;
            justify-content: center;
            /* Centralizei o conteúdo */
            position: relative;
            text-align: center;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.85);
            /* Fundo mais escuro */
            z-index: 1;
        }

        .hero-content {
            z-index: 2;
            max-width: 800px;
            text-align: center;
        }

        .hero-content h2 {
            font-family: var(--font-heading);
            font-size: 5em;
            /* Fonte maior */
            margin-bottom: 25px;
            line-height: 1.1;
            font-weight: 300;
            text-transform: none;
        }

        .hero-content h2 strong {
            color: var(--primary-color);
            font-weight: 700;
        }

        .hero-content p {
            font-size: 1.25em;
            margin-bottom: 50px;
            font-weight: 400;
            color: var(--text-muted);
        }

        /* --- NOVA SEÇÃO VITRINE (Merchan de Produtos) --- */
        .merchan-vitrine {
            background-color: var(--accent-dark);
            padding: 100px 5%;
        }

        .merchan-vitrine h3 {
            color: var(--text-light);
            margin-bottom: 30px;
        }

        .merchan-vitrine .subtitle {
            font-size: 1.2em;
            max-width: 800px;
            margin: 0 auto 60px;
            color: var(--text-muted);
            font-weight: 300;
        }

        .merchan-vitrine .btn {
            font-size: 1.1em;
            padding: 18px 45px;
        }


        /* --- Seção de Serviços (Tabela de Preços) --- */
        .services-section {
            background-color: var(--secondary-color);
        }

        .services-section h3 {
            margin-bottom: 60px;
        }

        .price-list-container {
            max-width: 900px;
            margin: 0 auto;
            text-align: left;
            border-radius: 5px;
            padding: 50px 40px;
            background-color: var(--accent-dark);
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.5), inset 0 0 10px rgba(184, 134, 11, 0.1);
        }

        .service-item {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: background-color 0.3s ease;
        }

        .service-item:hover {
            background-color: rgba(184, 134, 11, 0.05);
        }

        .service-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .service-item h4 {
            font-family: var(--font-primary);
            font-size: 1.4em;
            font-weight: 600;
            color: var(--text-light);
            margin: 0;
            line-height: 1.2;
        }

        .service-item p {
            font-size: 0.95em;
            font-weight: 400;
            color: var(--text-muted);
            margin-top: 8px;
            line-height: 1.4;
        }

        .service-price {
            font-family: var(--font-heading);
            font-size: 1.8em;
            font-weight: 700;
            color: var(--primary-color);
            text-align: right;
        }

        .services-section .btn {
            margin-top: 60px;
        }


        /* --- Seção Agendamento (Novo) --- */
        .agendamento-section {
            background-color: var(--secondary-color);
            padding: 100px 5%;
        }

        .agendamento-section p {
            font-size: 1.2em;
            max-width: 700px;
            margin: 0 auto 40px;
            color: var(--text-muted);
        }

        .agendamento-section .btn {
            font-size: 1.2em;
            padding: 20px 50px;
        }


        /* --- Rodapé (Footer) --- */
        .footer {
            background-color: var(--accent-dark);
            color: var(--text-muted);
            text-align: center;
            padding: 40px 5%;
            font-size: 0.9em;
            border-top: 1px solid rgba(184, 134, 11, 0.1);
        }

        /* --- Responsividade --- */
        @media (max-width: 992px) {
            .hero-content h2 {
                font-size: 4em;
            }

            .price-list-container {
                padding: 30px;
            }

            .service-item {
                grid-template-columns: 1fr max-content;
            }

            .service-item h4 {
                font-size: 1.3em;
            }

            .service-price {
                font-size: 1.6em;
            }

            h3 {
                font-size: 2.5em;
                letter-spacing: 3px;
            }
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
            }

            .nav {
                margin-top: 20px;
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px 10px;
            }

            .nav a {
                margin-left: 10px;
                margin-right: 10px;
            }

            .hero-content h2 {
                font-size: 3em;
            }

            .hero-content p {
                font-size: 1.1em;
            }

            .buttons-container {
                flex-direction: column;
                gap: 15px;
            }

            .btn {
                width: 100%;
            }

            .price-list-container {
                padding: 20px;
            }

            .service-item {
                grid-template-columns: 1fr;
                align-items: flex-start;
                gap: 5px;
            }

            .service-price {
                text-align: left;
                font-size: 1.5em;
                margin-top: 5px;
            }
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="logo">
            <div class="linha" style="display: flex; justify-content: space-between; align-items: center; gap: 20px;">
                <a href="index.php" style="font-size: 40px;margin-right: 50px; text-decoration: none;">❮</a>

                <a href="barbearia.php?id_brs=<?= $idBrs ?>" style="text-decoration: none;">
                    <h1><strong><?= htmlspecialchars($displayName) ?></strong></h1>
                </a>
            </div>

        </div>
        <nav class="nav">
            <a href="#home" class="active">Home</a>
            <a href="vitrine.php?brs=<?= $idBrs ?>">Produtos</a>
            <a href="#servicos">Serviços & Preços</a>
            <a href="#agendamento">Contato</a>
            <a href="../tcc/view/cadastroagendamentos.php?id_brs=<?= $idBrs ?>" class="cta-button">
                <i class="fas fa-calendar-alt"></i> Agendar
            </a>
        </nav>
    </header>

    <main id="home" class="hero-section">
        <div class="hero-content">
            <h2>Onde a arte do corte encontra a sua <strong>Excelência</strong></h2>
            <p>Com um toque de tradição e a precisão moderna, elevamos o padrão de barbearia. Seu estilo começa aqui.</p>
            <div class="buttons-container">
                <a href="../tcc/view/cadastroagendamentos.php?id_brs=<?= $idBrs ?>" class="btn primary">
                    <i class="fas fa-cut"></i> Agendar Agora
                </a>
                <a href="vitrine.php?brs=<?= $idBrs ?>" class="btn secondary">
                    <i class="fas fa-box"></i> Ver Produtos Exclusivos
                </a>
            </div>
        </div>
    </main>

    <section id="vitrine" class="merchan-vitrine">
        <h3>Linha Premium</h3>
        <p class="subtitle">Cada produto é selecionado ou desenvolvido para garantir que o seu corte e barba mantenham a perfeição até o próximo agendamento. Invista no seu cuidado.</p>

        <a href="vitrine.php?brs=<?= $idBrs ?>" class="btn primary">
            <i class="fas fa-shopping-bag"></i> Explorar Vitrine de Produtos
        </a>


    </section>

    <section id="servicos" class="services-section">
        <h3>Nossos Serviços</h3>

        <div class="price-list-container">
            <?php if (!empty($servicos)): ?>
                <?php

                ?>
                <?php foreach ($servicos as $serv):

                ?>
                    <div class="service-item">
                        <div>
                            <h4><i class="fas fa-hand-scissors" style="color:var(--primary-color); margin-right: 10px;"></i> <?= htmlspecialchars($serv['nome'] ?? 'Serviço') ?></h4>
                            <?php if (!empty($serv['descricao'])): ?>
                                <p><?= htmlspecialchars($serv['descricao']) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="service-price">R$ <?= number_format((float)($serv['preco'] ?? 0), 2, ',', '.') ?></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color:var(--text-muted); padding:20px; font-size:1.1em;">Nenhum serviço cadastrado para esta barbearia no momento.</p>
            <?php endif; ?>
        </div>

        <a href="../tcc/view/cadastroagendamentos.php?id_brs=<?= $idBrs ?>" class="btn primary">Agendar Agora</a>
    </section>

    <section id="agendamento" class="agendamento-section">
        <h3>Seu Próximo Agendamento</h3>
        <p>Pronto para aprimorar seu visual? Utilize nossa plataforma de agendamento online, rápida e intuitiva, para garantir seu horário com nossos melhores profissionais.</p>

        <a href="../tcc/view/cadastroagendamentos.php?id_brs=<?= $idBrs ?>" class="btn primary">
            <i class="fas fa-clock"></i> Agendar Online
        </a>
    </section>

    <footer class="footer">
        <p>Arte e Precisão em Cada Detalhe.</p>
        <p>&copy; 2025 **<?= htmlspecialchars($displayName) ?>**. Todos os direitos reservados.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const header = document.querySelector('.header');

            // Efeito de rolagem no Header
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
                updateActiveNav();
            });

            // Adiciona a classe 'active' ao link de navegação correto
            function updateActiveNav() {
                const sections = document.querySelectorAll('section, main');
                const navLinks = document.querySelectorAll('.nav a');

                let current = 'home';
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.clientHeight;
                    // Verifica se a seção está visível na janela
                    if (window.scrollY >= sectionTop - 150) { // Offset ajustado
                        current = section.getAttribute('id') || 'home';
                    }
                });

                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href').includes(current)) {
                        link.classList.add('active');
                    }
                });
            }

            // Rolagem suave para links internos
            document.querySelectorAll('.nav a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');

                    if (targetId.length > 1) {
                        const targetElement = document.querySelector(targetId);
                        const headerOffset = document.querySelector('.header').offsetHeight + 10; // Adiciona um pequeno offset
                        const elementPosition = targetElement.offsetTop;
                        const offsetPosition = elementPosition - headerOffset;

                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            updateActiveNav();
        });
    </script>
</body>

</html>