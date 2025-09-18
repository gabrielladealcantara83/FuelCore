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
  <title>Peças de Carro - FuelCore Style</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <a href="logout.php" class="logout-btn">Logout</a>
  <a href="ver_carrinho.php" class="carrinho-btn">🛒 Carrinho</a>
  <div class="page">
    <nav>
      <h2>Menu</h2>
      <a href="home.php">Peças mais vendidas</a>
      <a href="produtos_limpeza.php">Produtos de limpeza</a>
      <a href="acessorios.php">Acessórios</a>
      <a href="pecas.php" class="active">Peças de carro</a>
      <a href="contato.php">Contato</a>
      <a href="feedback.php">Feedback</a>
    </nav>

    <main>
      <h1 class="titulo-pagina">🔧 Peças de Carro</h1>
      <p>Encontre peças de alta performance para manter ou turbinar o seu carro!</p>

      <div class="produtos">

        <div class="produto">
          <img src="https://cdn.bbs.com/101/assets/images/products-v2/wheels/CI-R/CI0701_NurburgringEdition_Front_001.png" alt="Roda Vermelha e Preta" />
          <div class="info-produto">
            <h3>Roda Vermelha e Preta 4x</h3>
            <p class="preco">R$ 8.499,99</p>
            <p class="avaliacao">⭐⭐⭐⭐ (29 avaliações)</p>
            <a href="carrinho.php?acao=adicionar&id=13" class="btn">Adicionar ao carrinho</a>
          </div>
        </div>

        <div class="produto">
          <img src="https://cdn.bbs.com/101/assets/images/products-v2/wheels/CC-R/CC9201AD13_005.png" alt="Roda Dourada e Vermelha" />
          <div class="info-produto">
            <h3>Roda Dourada e Vermelha 4x</h3>
            <p class="preco">R$ 7.999,99</p>
            <p class="avaliacao">⭐⭐⭐⭐⭐ (63 avaliações)</p>
            <a href="carrinho.php?acao=adicionar&id=14" class="btn">Adicionar ao carrinho</a>
          </div>
        </div>

        <div class="produto">
          <img src="https://cdn.bbs.com/101/assets/images/products-v2/wheels/CH-R/CH-R_103_SatinBlack_Front_003.png" alt="Roda Prata" />
          <div class="info-produto">
            <h3>Roda Prata 4x</h3>
            <p class="preco">R$ 8.499,99</p>
            <p class="avaliacao">⭐⭐⭐⭐ (47 avaliações)</p>
            <a href="carrinho.php?acao=adicionar&id=15" class="btn">Adicionar ao carrinho</a>
          </div>
        </div>
      </div>
    </main>
  </div>
</body>
</html>