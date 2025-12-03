<?php
require './vendor/autoload.php';
require 'config/config.php';

use App\conexaoDB;

$conexao = (new conexaoDB())->getConnection();

// Verifica se estamos filtrando por barbearia (brs)
$brs = isset($_GET['brs']) ? intval($_GET['brs']) : 0;
$currentBarbearia = [];
$produtos = [];
$filterUnavailable = false;

try {

    if ($brs > 0) {

        // Carregar barbearia
        $bst = $conexao->prepare('SELECT * FROM barbearias WHERE id_brs = ? LIMIT 1');
        $bst->execute([$brs]);
        $currentBarbearia = $bst->fetch(PDO::FETCH_ASSOC) ?: [];

        // 1) Verificar se existe tabela produtos_barbearias
        $checkTbl = $conexao->prepare("
            SELECT COUNT(*) 
            FROM information_schema.tables 
            WHERE table_schema = DATABASE()
              AND LOWER(table_name) = 'produtos_barbearias'
        ");
        $checkTbl->execute();
        $temTabelaAssociacao = $checkTbl->fetchColumn() > 0;

        if ($temTabelaAssociacao) {

            // AQUI usa o filtro correto da tabela de ligação
            $pstmt = $conexao->prepare("
                SELECT p.id_pdt, p.nome, p.descricao, p.preco, p.imagem
                FROM produtos p
                JOIN produtos_barbearias pb ON pb.id_pdt = p.id_pdt
                WHERE pb.id_brs = ?
                  AND p.situacao = 1
                ORDER BY p.nome ASC
            ");
            $pstmt->execute([$brs]);
            $produtos = $pstmt->fetchAll(PDO::FETCH_ASSOC);
        } else {

            // 2) Se não existe tabela de associação, verificar se produtos tem coluna id_brs
            $checkCol = $conexao->prepare("
                SELECT COUNT(*)
                FROM information_schema.columns
                WHERE table_schema = DATABASE()
                  AND table_name = 'produtos'
                  AND column_name = 'id_brs'
            ");
            $checkCol->execute();
            $temColunaIdBrs = $checkCol->fetchColumn() > 0;

            if ($temColunaIdBrs) {

                $pstmt = $conexao->prepare("
                    SELECT id_pdt, nome, descricao, preco, imagem
                    FROM produtos
                    WHERE situacao = 1
                      AND id_brs = ?
                    ORDER BY nome ASC
                ");
                $pstmt->execute([$brs]);
                $produtos = $pstmt->fetchAll(PDO::FETCH_ASSOC);
            } else {
                // Sem forma de filtrar
                $filterUnavailable = true;
                $produtos = [];
            }
        }
    }

    // Se não filtrou ou filtro indisponível → mostrar todos
    if (!$brs || $filterUnavailable) {

        $pstmt = $conexao->prepare("
            SELECT id_pdt, nome, descricao, preco, imagem
            FROM produtos
            WHERE situacao = 1
            ORDER BY nome ASC
        ");
        $pstmt->execute();
        $produtos = $pstmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    $produtos = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Vitrine - <?= htmlspecialchars(!empty($currentBarbearia) ? ($currentBarbearia['nome_social'] ?? $currentBarbearia['nome_barbearia']) : ($painel['nome_barbearia'] ?? 'Barbearia')) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #C0A871;
            --accent-dark: #0f0f0f;
            --secondary-color: #0b0b0b;
            --text-light: #f4f4f4;
            --font-primary: 'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, Arial;
            --font-heading: 'Playfair Display', serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            font-family: var(--font-primary);
            background: var(--secondary-color);
            color: var(--text-light);
            line-height: 1.5
        }

        .header {
            background: var(--accent-dark);
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 40
        }

        .logo h1 {
            font-family: var(--font-heading);
            font-size: 1.6rem;
            color: var(--primary-color)
        }

        .nav a {
            color: var(--text-light);
            text-decoration: none;
            margin-left: 20px
        }

        .hero {
            padding: 80px 5%;
            text-align: left;
            background: linear-gradient(90deg, rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.2));
            min-height: 220px;
            display: flex;
            align-items: center
        }

        .hero h2 {
            font-family: var(--font-heading);
            font-size: 2rem;
            margin-bottom: 8px
        }

        .hero p {
            color: #ddd
        }

        .container {
            padding: 40px 5%
        }

        .vitrine-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 320px));
            gap: 22px;
            justify-content: center;
        }


        .produto {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(0, 0, 0, 0.06));
            border: 1px solid rgba(255, 255, 255, 0.04);
            padding: 14px;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            gap: 12px
        }

        .produto img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px
        }

        .produto h3 {
            font-size: 1.05rem;
            color: var(--text-light);
            margin-bottom: 6px
        }

        .produto p {
            font-size: 0.9rem;
            color: #cfcfcf;
            flex: 1
        }

        .produto .price {
            font-weight: 700;
            color: var(--primary-color);
            font-family: var(--font-heading);
            margin-top: 8px
        }

        .produto .actions {
            display: flex;
            gap: 8px;
            margin-top: 12px
        }

        .btn {
            display: inline-block;
            padding: 10px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600
        }

        .btn.primary {
            background: var(--primary-color);
            color: var(--accent-dark)
        }

        .btn.ghost {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: var(--text-light)
        }

        .empty {
            color: #bbb;
            padding: 30px;
            text-align: center
        }

        @media(max-width:600px) {
            .hero {
                padding: 40px 5%;
                text-align: center
            }

            .hero h2 {
                font-size: 1.4rem
            }
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="logo">
            <a href="barbearia.php?id_brs=<?= htmlspecialchars($currentBarbearia['id_brs'] ?? '') ?>" style="text-decoration: none;">
                <h1><?= htmlspecialchars(!empty($currentBarbearia) ? ($currentBarbearia['nome_social'] ?? $currentBarbearia['nome_barbearia']) : ($painel['nome_barbearia'] ?? 'Barbearia')) ?></h1>
            </a>
        </div>
        <nav class="nav">
            <?php if (!empty($brs)): ?>
                <a href="barbearia.php?id_brs=<?= $brs ?>">Home</a>
            <?php else: ?>
                <a href="index.php">Home</a>
            <?php endif; ?>
            <a href="vitrine.php<?= !empty($brs) ? '?brs=' . $brs : '' ?>">Vitrine</a>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div>
                <h2>Vitrine de Produtos</h2>
                <p>Produtos selecionados para cuidar do seu estilo. Encontre pomadas, shampoos, finalizadores e kits exclusivos.</p>
                <?php if (!empty($currentBarbearia)): ?>
                    <p style="margin-top:8px;color:#cfcfcf">Mostrando produtos de: <strong><?= htmlspecialchars($currentBarbearia['nome_social'] ?? $currentBarbearia['nome_barbearia'] ?? 'Barbearia') ?></strong></p>
                <?php elseif ($brs > 0 && $filterUnavailable): ?>
                    <p style="margin-top:8px;color:#e0b87a">Esta barbearia não tem associação de produtos configurada; exibindo todos os produtos.</p>
                <?php endif; ?>
            </div>
        </section>

        <section class="container">
            <h3 style="font-family:var(--font-heading);margin-bottom:18px">Produtos em destaque</h3>

            <?php if (!empty($produtos)): ?>
                <div class="vitrine-grid">
                    <?php foreach ($produtos as $prod): ?>
                        <article class="produto">

                            <?php
                            // Caminho base onde as imagens ficam (AJUSTE AQUI SE NECESSÁRIO)
                            $basePath =  BASE_URL;

                            // Se existir imagem:
                            if (!empty($prod['imagem'])) {

                                // Se já for URL completa (http ou https), usa direto
                                if (preg_match('/^https?:\/\//i', $prod['imagem'])) {
                                    $img = $prod['imagem'];
                                } else {
                                    // Constrói caminho completo
                                    $img = $basePath . $prod['imagem'];
                                }
                            } else {
                                // Imagem padrão
                                $img = $basePath . '/assets/images/no-image.png';
                            }
                            ?>

                            <img src="<?= htmlspecialchars($img) ?>"
                                alt="<?= htmlspecialchars($prod['nome']) ?>">

                            <h3><?= htmlspecialchars($prod['nome']) ?></h3>

                            <?php if (!empty($prod['descricao'])): ?>
                                <p><?= htmlspecialchars(mb_strimwidth($prod['descricao'], 0, 160, '...')) ?></p>
                            <?php endif; ?>

                            <div class="price">
                                R$ <?= number_format((float)($prod['preco'] ?? 0), 2, ',', '.') ?>
                            </div>

                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>

                <div class="empty">Nenhum produto disponível no momento.</div>
            <?php endif; ?>
        </section>
    </main>

    <footer style="background:var(--accent-dark);padding:24px 5%;color:var(--text-light);text-align:center">
        <small>&copy; <?= date('Y') ?> <?= htmlspecialchars(!empty($currentBarbearia) ? ($currentBarbearia['nome_social'] ?? $currentBarbearia['nome_barbearia']) : ($painel['nome_barbearia'] ?? 'Barbearia')) ?> - Todos os direitos reservados</small>
    </footer>
</body>

</html>