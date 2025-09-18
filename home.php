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
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Home - FuelCore Style</title>
<link rel="stylesheet" href="styles.css" />
</head>
<body>
  <a href="logout.php" class="logout-btn">Logout</a>
  <a href="ver_carrinho.php" class="carrinho-btn">🛒 Carrinho</a>
  <div class="page">
    <nav>
      <h2>Menu</h2>
      <a href="home.php" class="active">Peças em destaque</a>
      <a href="produtos_limpeza.php">Produtos de limpeza</a>
      <a href="acessorios.php">Acessórios</a>
      <a href="pecas.php">Peças de carro</a>
      <a href="contato.php">Contato</a>
      <a href="feedback.php">Feedback</a>
    </nav>

        <main>
  <h2>Bem-vindo, <?= htmlspecialchars($_SESSION["usuario"]) ?>!</h2>
  <p>Explore os melhores produtos para seu carro esportivo.</p>

  <h4 style="margin-top: 2rem;">Produtos em destaque</h4>
  
  <div class="produtos">
    <div class="produto">
      <img src="https://acdn-us.mitiendanube.com/stores/002/247/265/products/d_nq_np_2x_815642-mlb51897911482_102022-f-741d7709e414516c4317109123575003-1024-1024.webp" alt="Filtro de Ar Esportivo" />
      <div class="info-produto">
        <h3>Filtro de Ar K&N</h3>
        <p class="preco">R$ 469,99</p>
        <p class="avaliacao">⭐⭐⭐⭐⭐ (48 avaliações)</p>
      <a href="carrinho.php?acao=adicionar&id=1" class="btn">Adicionar ao carrinho</a>
      </div>
    </div>
    <div class="produto">
      <img src="https://http2.mlstatic.com/D_NQ_NP_702798-MLB72320637022_102023-O.webp" alt="Volante Esportivo" />
      <div class="info-produto">
        <h3>Volante Drift Pro</h3>
        <p class="preco">R$ 699,99</p>
        <p class="avaliacao">⭐⭐⭐⭐ (31 avaliações)</p>
       <a href="carrinho.php?acao=adicionar&id=2" class="btn">Adicionar ao carrinho</a>
      </div>
</div>
    <div class="produto">
      <img src="https://cdn.awsli.com.br/600x450/2083/2083321/produto/211799502/kit-turbo-apr-dtr6054-vw-golf-gti-mk7-jetta-gli-tiguan-audi-a3-s3-tt-tts-t410000-bpy1mr9z01.png" alt="Kit Turbo" />
      <div class="info-produto">
        <h3>Kit Turbo 2.0</h3>
        <p class="preco">R$ 4.199,00</p>
        <p class="avaliacao">⭐⭐⭐⭐⭐ (48 avaliações)</p>
        <a href="carrinho.php?acao=adicionar&id=3" class="btn">Adicionar ao carrinho</a>
      </div>
    </div>
    <div class="produto">
      <img src="https://image.made-in-china.com/202f0j00aUNRJhuyEepw/-Qisong-Gradient-Blue-Titanium-Exhaust-Muffler-Tips-for-Cars.webp" alt="Escape Titanio" />
      <div class="info-produto">
        <h3>Escape Titanio</h3>
        <p class="preco">R$ 249,99</p>
        <p class="avaliacao">⭐⭐⭐⭐⭐ (48 avaliações)</p>
       <a href="carrinho.php?acao=adicionar&id=4" class="btn">Adicionar ao carrinho</a>
      </div>
    </div>
    <div class="produto">
      <img src="https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcRgnlVcF2Cc9D5ARufYfYSuJ2VbV3jHN71bzITmpG2KDvpWv7TOqTNkShUS5M7yutwlrLYt7Rwc277QWgvljgs2um9xsgHIMZGaeEw9Hj4HJdzLmNidiqts" alt="supercharger v8 mustang" />
      <div class="info-produto">
        <h3>SuperCharger V8 Mustang</h3>
        <p class="preco">R$ 19,750,98</p>
        <p class="avaliacao">⭐⭐⭐⭐ (31 avaliações)</p>
       <a href="carrinho.php?acao=adicionar&id=5" class="btn">Adicionar ao carrinho</a>
      </div>
    </div>
  </div>
      <div class="produtos-destaque">
        </div>
    </main>
  </div>
</body>
</html>