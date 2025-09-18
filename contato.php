<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Contato - FuelCore Style</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <div class="page">
    <nav>
      <h2>Menu</h2>
      <a href="home.php">Peças mais vendidas</a>
      <a href="produtos_limpeza.php">Produtos de limpeza</a>
      <a href="acessorios.php">Acessórios</a>
      <a href="pecas.php">Peças de carro</a>
      <a href="contato.php" class="active">Contato</a>
      <a href="feedback.php">Feedback</a>
    </nav>

    <main>
      <h1 class="titulo-pagina">📞 Contato</h1>
      <p>Tem alguma dúvida, sugestão ou problema? Fale com a gente!</p>

      <div class="form-contato">
        <form action="#" method="post">
          <label for="nome">Nome:</label>
          <input type="text" id="nome" name="nome" required>

          <label for="email">E-mail:</label>
          <input type="email" id="email" name="email" required>

          <label for="assunto">Assunto:</label>
          <input type="text" id="assunto" name="assunto" required>

          <label for="mensagem">Mensagem:</label>
          <textarea id="mensagem" name="mensagem" rows="5" required></textarea>

          <button type="submit" class="btn">Enviar</button>
        </form>
      </div>

      <div class="info-contato">
        <h3>📍 Endereço</h3>
        <p>Av. Velozes e Furiosos, 1320 - São José dos Pinhais, SJP</p>

        <h3>📧 E-mail</h3>
        <p>contato@fuelcorestyle.com</p>

        <h3>📱 WhatsApp</h3>
        <p>(41) 99547-0052</p>
      </div>
    </main>
  </div>
</body>
</html>