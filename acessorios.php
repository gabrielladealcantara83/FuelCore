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
  <title>Acessórios - FuelCore Style</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <a href="logout.php" class="logout-btn">Logout</a>
  <a href="ver_carrinho.php" class="carrinho-btn">🛒 Carrinho</a>
  <div class="page">
    <nav>
      <h2>Menu</h2>
      <a href="home.php">Peças em destaque</a>
      <a href="produtos_limpeza.php">Produtos de limpeza</a>
      <a href="acessorios.php" class="active">Acessórios</a>
      <a href="pecas.php">Peças de carro</a>
      <a href="contato.php">Contato</a>
      <a href="feedback.php">Feedback</a>
    </nav>

    <main>
      <h1 class="titulo-pagina">🧰 Acessórios</h1>
      <p>Complete o visual do seu carro com os acessórios ideais!</p>

      <div class="produtos">

        <div class="produto">
          <img src="https://http2.mlstatic.com/D_NQ_NP_750243-MLB50401634766_062022-O-aerofolio-gt-wing-universal-asa-track-day-com-suporte.webp" alt="Aerofolio" />
          <div class="info-produto">
            <h3>Aerofolio</h3>
            <p class="preco">R$ 199,99</p>
            <p class="avaliacao">⭐⭐⭐⭐⭐ (62 avaliações)</p>
            <a href="carrinho.php?acao=adicionar&id=10" class="btn">Adicionar ao carrinho</a>
          </div>
        </div>

        <div class="produto">
          <img src="https://http2.mlstatic.com/D_NQ_NP_853736-MLB91633634563_092025-O-aerofolio-preto-bmw-g20-320i-330i-m340i-2019-2020-g80-m3.webp" alt="Aerofolio BMW" />
          <div class="info-produto">
            <h3>Aerofolio BMW</h3>
            <p class="preco">R$ 529,99</p>
            <p class="avaliacao">⭐⭐⭐⭐ (39 avaliações)</p>
            <a href="carrinho.php?acao=adicionar&id=11" class="btn">Adicionar ao carrinho</a>
          </div>
        </div>

        <div class="produto">
          <img src="https://http2.mlstatic.com/D_NQ_NP_984676-MLB78994982412_092024-O-capa-protetora-para-carro-esportivo-maserati-granturismo.webp" alt="Capa Protetora" />
          <div class="info-produto">
            <h3>Capa Protetora</h3>
            <p class="preco">R$ 149,99</p>
            <p class="avaliacao">⭐⭐⭐⭐⭐ (45 avaliações)</p>
            <a href="carrinho.php?acao=adicionar&id=12" class="btn">Adicionar ao carrinho</a>
          </div>
        </div>
      </div>
    </main>
  </div>
</body>
</html>