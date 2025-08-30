<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro de Barbeiro</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root {
      --bg-primary: #1C1C1C;
      --bg-secondary: #2F2F2F;
      --highlight: #CBA135;
      --text-light: #F1F1F1;
      --accent-red: #8B1E1E;
    }
  </style>
</head>
<body class="bg-[var(--bg-primary)] text-[var(--text-light)]">
  <header class="bg-[var(--bg-secondary)] py-6 text-center">
    <div class="container mx-auto">
      <h1 class="text-3xl font-bold">Cadastro de Barbeiro</h1>
      <p class="text-lg mt-2">Preencha suas informações para começar a usar o sistema</p>
    </div>
  </header>

  <section class="py-12">
    <div class="container mx-auto px-4 max-w-2xl">
      <div class="bg-[var(--bg-secondary)] p-8 rounded-lg shadow-lg">
        <h2 class="text-2xl font-bold mb-6 text-[var(--highlight)]">Informações do Barbeiro</h2>
        <div>
          <div class="mb-4">
            <label for="nome" class="block text-sm font-medium mb-1">Nome Completo</label>
            <input type="text" id="nome" class="w-full p-2 rounded bg-[var(--bg-primary)] text-[var(--text-light)] border border-[var(--highlight)] focus:outline-none focus:border-[var(--accent-red)]" placeholder="Digite seu nome" required>
          </div>
          <div class="mb-4">
            <label for="email" class="block text-sm font-medium mb-1">E-mail</label>
            <input type="email" id="email" class="w-full p-2 rounded bg-[var(--bg-primary)] text-[var(--text-light)] border border-[var(--highlight)] focus:outline-none focus:border-[var(--accent-red)]" placeholder="Digite seu e-mail" required>
          </div>
          <div class="mb-4">
            <label for="telefone" class="block text-sm font-medium mb-1">Telefone</label>
            <input type="tel" id="telefone" class="w-full p-2 rounded bg-[var(--bg-primary)] text-[var(--text-light)] border border-[var(--highlight)] focus:outline-none focus:border-[var(--accent-red)]" placeholder="(XX) XXXXX-XXXX" required>
          </div>
          <div class="mb-4">
            <label for="cpf" class="block text-sm font-medium mb-1">CPF</label>
            <input type="text" id="cpf" class="w-full p-2 rounded bg-[var(--bg-primary)] text-[var(--text-light)] border border-[var(--highlight)] focus:outline-none focus:border-[var(--accent-red)]" placeholder="XXX.XXX.XXX-XX" required>
          </div>
          <h2 class="text-2xl font-bold mb-6 mt-8 text-[var(--highlight)]">Endereço do Estabelecimento</h2>
          <div class="mb-4">
            <label for="nome-estabelecimento" class="block text-sm font-medium mb-1">Nome da Barbearia</label>
            <input type="text" id="nome-estabelecimento" class="w-full p-2 rounded bg-[var(--bg-primary)] text-[var(--text-light)] border border-[var(--highlight)] focus:outline-none focus:border-[var(--accent-red)]" placeholder="Nome da barbearia" required>
          </div>
          <div class="mb-4">
            <label for="cep" class="block text-sm font-medium mb-1">CEP</label>
            <input type="text" id="cep" class="w-full p-2 rounded bg-[var(--bg-primary)] text-[var(--text-light)] border border-[var(--highlight)] focus:outline-none focus:border-[var(--accent-red)]" placeholder="XXXXX-XXX" required>
          </div>
          <div class="mb-4">
            <label for="endereco" class="block text-sm font-medium mb-1">Endereço</label>
            <input type="text" id="endereco" class="w-full p-2 rounded bg-[var(--bg-primary)] text-[var(--text-light)] border border-[var(--highlight)] focus:outline-none focus:border-[var(--accent-red)]" placeholder="Rua, número, bairro" required>
          </div>
          <div class="mb-4">
            <label for="cidade" class="block text-sm font-medium mb-1">Cidade</label>
            <input type="text" id="cidade" class="w-full p-2 rounded bg-[var(--bg-primary)] text-[var(--text-light)] border border-[var(--highlight)] focus:outline-none focus:border-[var(--accent-red)]" placeholder="Digite a cidade" required>
          </div>
          <div class="mb-4">
            <label for="estado" class="block text-sm font-medium mb-1">Estado</label>
            <input type="text" id="estado" 
            class="w-full p-2 rounded bg-[var(--bg-primary)] text-[var(--text-light)] border border-[var(--highlight)] focus:outline-none focus:border-[var(--accent-red)]" placeholder="Digite o estado" required>
          </div>
          <button type="submit" class="w-full bg-[var(--highlight)] text-[var(--bg-primary)] font-semibold py-2 px-4 rounded-lg hover:bg-[var(--accent-red)] transition"><a href="/index.php">Cadastrar</a></button>
        </div>
      </div>
    </div>
  </section>

  <footer class="bg-[var(--bg-secondary)] py-4 text-center">
    <div class="container mx-auto">
      <p>&copy; 2025 Sistema de Barbearia. Todos os direitos reservados.</p>
    </div>
  </footer>
</body>
</html>