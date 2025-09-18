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
  <title>Produtos de Limpeza - FuelCore Style</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <a href="logout.php" class="logout-btn">Logout</a>
  <a href="ver_carrinho.php" class="carrinho-btn">🛒 Carrinho</a>
  <div class="page">
    <nav>
      <h2>Menu</h2>
      <a href="home.php">Peças em destaque</a>
      <a href="produtos_limpeza.php" class="active">Produtos de limpeza</a>
      <a href="acessorios.php">Acessórios</a>
      <a href="pecas.php">Peças de carro</a>
      <a href="contato.php">Contato</a>
      <a href="feedback.php">Feedback</a>
    </nav>

    <main>
      <h1 class="titulo-pagina">🧼 Produtos de Limpeza</h1>
      <p>Encontre os melhores produtos para manter seu carro brilhando como novo!</p>

      <div class="produtos">

        <div class="produto">
          <img src="https://http2.mlstatic.com/D_NQ_NP_2X_943738-MLB74142047410_012024-F-kit-limpeza-automotiva-profissional-lava-rapido-moto-vonixx.webp" alt="Kit Limpeza" />
          <div class="info-produto">
            <h3>Kit Limpeza</h3>
            <p class="preco">R$ 264,99</p>
            <p class="avaliacao">⭐⭐⭐⭐⭐ (58 avaliações)</p>
            <a href="carrinho.php?acao=adicionar&id=6" class="btn">Adicionar ao carrinho</a>
          </div>
        </div>

        <div class="produto">
          <img src="https://http2.mlstatic.com/D_NQ_NP_823538-MLB90053674992_082025-O-kit-5-pincel-lavagem-detalhada-limpeza-carro-moto-automotivo.webp" alt="Pinceis Lavagem" />
          <div class="info-produto">
            <h3>Pinceis Lavagem</h3>
            <p class="preco">R$ 49,90</p>
            <p class="avaliacao">⭐⭐⭐⭐ (34 avaliações)</p>
            <a href="carrinho.php?acao=adicionar&id=7" class="btn">Adicionar ao carrinho</a>
          </div>
        </div>

        <div class="produto">
          <img src="https://http2.mlstatic.com/D_NQ_NP_665833-MLB80585388322_112024-O-kit-limpeza-iniciante-automotivo-carro-moto-caminhao.webp" alt="Kit Limpeza Iniciante" />
          <div class="info-produto">
            <h3>Kit Limpeza Iniciante</h3>
            <p class="preco">R$ 149,90</p>
            <p class="avaliacao">⭐⭐⭐⭐⭐ (74 avaliações)</p>
            <a href="carrinho.php?acao=adicionar&id=8" class="btn">Adicionar ao carrinho</a>
          </div>
        </div>

        <div class="produto">
          <img src="https://http2.mlstatic.com/D_NQ_NP_917915-MLA82150586656_022025-O.webp" alt="Pano Limpeza" />
          <div class="info-produto">
            <h3>Pano Limpeza</h3>
            <p class="preco">R$ 14,90</p>
            <p class="avaliacao">⭐⭐⭐⭐ (45 avaliações)</p>
            <a href="carrinho.php?acao=adicionar&id=9" class="btn">Adicionar ao carrinho</a>
          </div>
        </div>

      </div>
    </main>
  </div>
</body>
</html>