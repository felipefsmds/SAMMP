<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Realeza - Barbearia</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <link rel="stylesheet" href="index.css?v=1.0">

</head>

<body>
  <?php include 'header.php';?>
  <!-- Carrossel de imagens -->
  <section class="carousel">
    <div class="carousel-container">
      <div class="carousel-slide active">
        <img src="img copy/img1.jpg" alt="Barbearia 1">
      </div>
      <div class="carousel-slide">
        <img src="img copy/img2.jpg" alt="Barbearia 2">
      </div>
      <div class="carousel-slide">
        <img src="img copy/img3.jpg" alt="Barbearia 3">
      </div>
      <div class="carousel-slide">
        <img src="img copy/img5.avif" alt="Barbearia 3">
      </div>
      <div class="carousel-slide">
        <img src="img copy/img6.avif" alt="Barbearia 3">
      </div>
    </div>
    <button class="carousel-btn prev">❮</button>
    <button class="carousel-btn next">❯</button>
  </section>

  <section id="servicos" class="section services">
    <h3>Nossos Serviços</h3>
    <div class="services-cards">
      <div class="card">
        <h4>Corte de Cabelo</h4>
        <p>Estilo clássico ou moderno, você escolhe.</p>
      </div>
      <div class="card">
        <h4>Barba</h4>
        <p>Design, aparo ou navalha, com produtos premium.</p>
      </div>
      <div class="card">
        <h4>Sobrancelha</h4>
        <p>Alinhamento perfeito para seu visual.</p>
      </div>

    </div>
  </section>




  <section id="sobre" class="section">
    <h3>Sobre</h3>
    <p>A Barbearia Realeza nasceu com o propósito de oferecer
      mais do que cortes — oferecemos experiências. Fundada
      por apaixonados pela arte da barbearia, unimos estilo,
      tradição e atendimento de
      qualidade. Desde o primeiro dia, nosso compromisso é
      fazer cada cliente se sentir como rei
      .</p>
  </section>
  <section id="contato" class="section">
    <h3>Fale Conosco</h3>
    <p>Telefone: (18) 997667204</p>
    <p>Email: contato@realezabarbearia.com</p>
    <p>Endereço: Rua dos Reis, 123 - Centro, Cidade/SP</p>
  </section>


  <?php include 'footer.php'; ?>

  <!-- JavaScript do Carrossel e Vitrine -->
  <script src="script.js"></script>

</body>

</html>