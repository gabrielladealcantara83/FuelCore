<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

// Limpa o carrinho após finalizar
unset($_SESSION["carrinho"]);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Compra Finalizada</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    .compra-finalizada {
      text-align: center;
      margin-top: 100px;
    }

    .compra-finalizada h1 {
      color: #2ecc71;
      font-size: 2.5rem;
    }

    .compra-finalizada p {
      font-size: 1.2rem;
      margin-top: 20px;
    }

    .compra-finalizada a {
      display: inline-block;
      margin-top: 30px;
      padding: 12px 20px;
      background-color: #3498db;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      transition: background-color 0.3s;
    }

    .compra-finalizada a:hover {
      background-color: #2980b9;
    }
  </style>
</head>
<body>
  <div class="compra-finalizada">
    <h1>✅ Compra Finalizada com Sucesso!</h1>
    <p>Obrigado por comprar na FuelCore Style. Seu pedido está sendo processado.</p>
    <a href="home.php">Voltar para a loja</a>
  </div>
</body>
</html>