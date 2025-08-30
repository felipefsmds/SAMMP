<style>
  header {
    background-color: var(--bg-secondary);
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: fixed;
    top: 0; /* garante que fique no topo */
    z-index: 1000;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.5);
    height: 11vh;
    padding: 0 20px;
  }

  header h1 {
    color: var(--highlight);
    font-size: 32px;
    margin-left: 50px;
  }

  nav {
    display: flex;
    flex: 1;
    justify-content: center;
    gap: 30px;
  }

  nav a {
    color: var(--text-light);
    font-weight: bold;
    transition: color 0.3s;
  }

  nav a:hover {
    color: var(--highlight);
  }

  .btn-entrar {
    background-color: var(--highlight);
    padding: 8px 12px;
    font-size: 0.8rem;
    border-radius: 15px;
    color: var(--bg-primary);
    transition: all 0.3s;
  }

  .btn-entrar:hover {
    background-color: var(--bg-secondary);
    transform: scale(1.05);
  }

  .btn-entrar:active {
    transform: scale(0.98);
  }

  .avatar {
    width: 45px;
    height: 45px;
    background-color: var(--highlight);
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.2rem;
    color: var(--bg-primary);
    transition: transform 0.3s, box-shadow 0.3s;
    box-shadow: 0 2px 6px rgba(0,0,0,0.5);
  }

  .avatar:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.6);
  }
</style>

<header>
  <a href="index.php">
    <h1>Realeza</h1>
  </a>
  <nav>
    <a href="index.php">Home</a>
    <a href="index.php#servicos">Serviços</a>
    <a href="index.php#sobre">Sobre</a>
    <a href="index.php#contato">Contato</a>
    <a href="agendamento.php">Agendar</a>
    <a href="vitrine.php">Vitrine</a>
    <a href="carrinho.php">Carrinho</a>

    <?php if (!isset($_SESSION['usuario'])): ?>
      <a href="login.php"><button class="btn-entrar">ENTRAR</button></a>
    <?php else: ?>
      <a href="perfil.php">
        <div class="avatar" id="avatar">
          <?php echo strtoupper(substr($_SESSION['usuario'], 0, 1)); ?>
        </div>
      </a>
    <?php endif; ?>
  </nav>
</header>
