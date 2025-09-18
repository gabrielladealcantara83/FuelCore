<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}
if (empty($_SESSION['carrinho'])) {
    echo "<p>Seu carrinho está vazio.</p>";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Seu Carrinho</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
<div class="page">
  <header class="header-carrinho">
  <h1>🛒 Seu Carrinho</h1>
<h3><a href="home.php" class="btn-carrinho verde pequeno">← Continuar comprando</a></h3>
  </header>
  <main class="main-carrinho">
 
    <?php
    if (empty($_SESSION['carrinho'])) {
        echo "<p class='vazio'>Seu carrinho está vazio.</p>";
    } else {
        echo "<div class='carrinho-itens'>";
        $total = 0;
        foreach ($_SESSION['carrinho'] as $id => $item) {
            $subtotal = $item['preco'] * $item['quantidade'];
            echo "<div class='item-carrinho'>";
            echo "<div class='info'>";
            echo "<h3>{$item['nome']}</h3>";
            echo "<p>Preço: R$ {$item['preco']}</p>";
            echo "<p>Quantidade: {$item['quantidade']}</p>";
            echo "<p>Subtotal: R$ $subtotal</p>";
            echo "</div>";
            echo "<a href='carrinho.php?acao=remover&id=$id' class='btn-remover'>🗑 Remover</a>";
            echo "</div>";
            $total += $subtotal;
        }
        echo "</div>";
        echo "<h3 class='total'>Total: R$ $total</h3>";
    ?>
    <div class="botoes-carrinho">
      <a href="home.php" class="btn-carrinho verde pequeno">← Continuar comprando</a>
      <a href="finalizar.php" class="btn-carrinho azul pequeno">✔ Finalizar compra</a>
    </div>
    <?php } ?>
  </main>
</div>
</div>
</body>
</html>