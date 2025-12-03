<?php
require_once __DIR__ . '/../config/config.php';

$base = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
$logged = isset($_SESSION) && (isset($_SESSION['id']) || isset($_SESSION['id_usu']) || isset($_SESSION['user_id']));
?>

<aside class="sidebar">
    <a class="sidebar-logo" href="<?= $base ?>/index.php" aria-label="Ir para o início">
        <span class="logo-mini">S</span>
        <span class="logo-full">SAMMP</span>
    </a>

    <nav class="sidebar-menu">
        <ul>

            <li><a href="<?= $base ?>/view/perfil.php"> <span class="menu-text">Conta</span></a></li>
            <li><a href="<?= $base ?>/view/favoritos.php"> <span class="menu-text">Favoritos</span></a></li>

            <!-- 🔥 NOVO ITEM ADICIONADO: AGENDA -->
            <li><a href="<?= $base ?>/view/agenda.php"> <span class="menu-text">Agenda</span></a></li>

            <?php if ($logged): ?>
                <li><a href="<?= $base ?>/view/logout.php"> <span class="menu-text">Sair</span></a></li>
            <?php else: ?>
                <li><a href="<?= $base ?>/view/login_user.php"> <span class="menu-text">Entrar</span></a></li>
            <?php endif; ?>

        </ul>
    </nav>
</aside>

<style>

    .user-profile {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 10px 20px 20px;
        opacity: 0;
        transition: opacity 0.1s ease 0.2s;
    }
    .sidebar:hover .user-profile {
        opacity: 1;
    }
    .user-profile img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #ff6600;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
    }

    .sidebar-logo {
        padding: 0 20px 10px;
    }

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100%;
        z-index: 1000;
        width: 60px;
        background-color: #ffffff;
        padding: 20px 0;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
        border-right: 1px solid #e0e0e0;
        flex-shrink: 0;
        overflow-x: hidden;
        transition: width 0.3s ease;
    }

    .sidebar:hover {
        width: 250px;
    }

    .sidebar-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        padding: 0 12px 20px;
        color: #ff6600;
        white-space: nowrap;
    }

    .sidebar-logo .logo-full { 
        display: none; 
        font-size: 1.2em; 
        font-weight:700 
    }

    .sidebar-logo .logo-mini { 
        display: inline-block; 
        font-size: 1.2em; 
        font-weight:700 
    }

    .sidebar:hover .sidebar-logo .logo-full { display: inline-block }
    .sidebar:hover .sidebar-logo .logo-mini { display: none }

    .sidebar-menu ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar-menu li a {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        text-decoration: none;
        color: #333;
        font-weight: 600;
        transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
    }

    .sidebar-menu li a span {
        opacity: 0;
        transition: opacity 0.1s ease 0.2s;
        margin-left: 10px;
        white-space: nowrap;
    }

    .sidebar:hover .sidebar-menu li a span {
        opacity: 1;
    }

    .sidebar-menu li a:hover {
        background-color: #ff6600;
        color: white;
        transform: translateX(5px) scale(1.02);
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    /* ÍCONES */
    .sidebar-menu li a::before {
        content: '';
        font-size: 1.2em;
    }

    .sidebar-menu li:nth-child(1) a::before { content: '👤'; }
    .sidebar-menu li:nth-child(2) a::before { content: '⭐'; }
    .sidebar-menu li:nth-child(3) a::before { content: '📅'; } /* agenda */
    .sidebar-menu li:nth-child(4) a::before { content: '🚪'; }

    .sidebar-menu li:last-child {
        margin-top: 20px;
        padding-top: 10px;
        border-top: 1px solid #eee;
    }

</style>
