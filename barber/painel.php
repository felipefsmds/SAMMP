<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema de Barbearia - Apresentação</title>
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
    <div class="container mx-auto flex justify-center items-center gap-10 color-;">
      <h1 class="text-3xl font-bold flex items-center">SAMP</h1>
      <h1 class="text-3xl font-bold">Sistema de Barbearia</h1>
    </div>
  </header>

  <section class="py-12">
    <div class="container mx-auto px-4">
      <h2 class="text-2xl font-bold text-center mb-8 text-[var(--highlight)]">O que nosso sistema oferece</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
        <div class="bg-[var(--bg-secondary)] p-6 rounded-lg shadow-lg text-center">
          <h3 class="text-xl font-semibold mb-2 text-[var(--highlight)]">Agendamento Online</h3>
          <p class="text-[var(--text-light)]">Seus clientes podem agendar horários de forma prática e rápida, diretamente pelo sistema.</p>
        </div>
        <div class="bg-[var(--bg-secondary)] p-6 rounded-lg shadow-lg text-center">
          <h3 class="text-xl font-semibold mb-2 text-[var(--highlight)]">Gestão de Agenda</h3>
          <p class="text-[var(--text-light)]">Controle sua agenda com facilidade, organizando horários e compromissos em um só lugar.</p>
        </div>
        <div class="bg-[var(--bg-secondary)] p-6 rounded-lg shadow-lg text-center">
          <h3 class="text-xl font-semibold mb-2 text-[var(--highlight)]">Vitrine de Produtos</h3>
          <p class="text-[var(--text-light)]">Exiba seus produtos de forma atraente para aumentar as vendas e destacar sua marca.</p>
        </div>
        <div class="bg-[var(--bg-secondary)] p-6 rounded-lg shadow-lg text-center">
          <h3 class="text-xl font-semibold mb-2 text-[var(--highlight)]">Gestão de Funcionários</h3>
          <p class="text-[var(--text-light)]">Adicione e gerencie funcionários que trabalham na sua barbearia, simplificando a administração.</p>
        </div>
      </div>
      <div class="text-center mt-8">
        <a href="cadastrobarber.php" class="bg-[var(--highlight)] text-[var(--bg-primary)] font-semibold py-2 px-6 rounded-lg hover:bg-[var(--accent-red)] transition">Sou Barbeiro</a>
      </div>
    </div>
  </section>

  <footer class="bg-[var(--bg-secondary)] py-4 text-center flex justify-center items-end">
    <div class="container mx-auto">
    
    </div>
  </footer>
</body>
</html>