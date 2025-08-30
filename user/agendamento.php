<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Agendamento | Realeza</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  
  
</head>

<body>
  <style>
    :root {
    --bg-primary: #1C1C1C;
    --bg-secondary: #2F2F2F;
    --highlight: #CBA135;
    --text-light: #F1F1F1;
  }

  body {
    margin: 0;
    font-family: 'Montserrat', sans-serif;
    background-color: var(--bg-primary);
    color: var(--text-light);
  }

  * {
    text-decoration: none;

  }
  
  
  main {
    max-width: 600px;
    margin: 40px auto;
    background-color: var(--bg-secondary);
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
  }

  h2 {
    text-align: center;
    color: var(--highlight);
    margin-bottom: 30px;
  }

  form {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  label {
    font-weight: bold;
  }

  input,
  select,
  textarea {
    padding: 12px;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    background-color: #444;
    color: var(--text-light);
  }

  input:focus,
  select:focus,
  textarea:focus {
    outline: none;
    box-shadow: 0 0 0 2px var(--highlight);
  }
  </style>

  <?php  include 'header.php'; ?>

  <main>
    <h2>Agende seu Horário</h2>
    <form onsubmit="return validarFormulario()">
      <label for="nome">Nome completo:</label>
      <input type="text" id="nome" name="nome" required>

      <label for="telefone">Telefone/WhatsApp:</label>
      <input type="tel" id="telefone" name="telefone" required placeholder="(99) 99999-9999">

      <label for="servico">Serviço desejado:</label>
      <select id="servico" name="servico" required>
        <option value="">Selecione</option>
        <option value="corte">Corte de Cabelo</option>
        <option value="barba">Barba</option>
        <option value="sobrancelha">Sobrancelha</option>
        <option value="vip">Pacote VIP</option>
      </select>

      <label for="data">Data:</label>
      <input type="date" id="data" name="data" required>

      <label for="hora">Horário:</label>
      <input type="time" id="hora" name="hora" required>

      <button class="btn-entra" type="submit">Confirmar Agendamento</button>
    </form>
  </main>

  <?php include 'footer.php'; ?>

  <script>
    function validarFormulario() {
      const nome = document.getElementById("nome").value.trim();
      const telefone = document.getElementById("telefone").value.trim();
      const servico = document.getElementById("servico").value;
      const data = document.getElementById("data").value;
      const hora = document.getElementById("hora").value;

      if (!nome || !telefone || !servico || !data || !hora) {
        alert("Por favor, preencha todos os campos.");
        return false;
      }

      alert("Agendamento confirmado! Entraremos em contato em breve.");
      return true;
    }
  </script>

</body>

</html>