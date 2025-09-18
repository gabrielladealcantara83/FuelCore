<?php
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nome, $email, $senha);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $erro = "Erro ao cadastrar: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Cadastro</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
<div class="container">
  <form action="cadastro.php" method="POST">
    <h2>Cadastro</h2>
    <?php if (isset($erro)) echo "<p style='color:red'>$erro</p>"; ?>
    <label>Nome completo</label>
    <input type="text" name="nome" required />

    <label>Email</label>
    <input type="email" name="email" required />

    <label>Senha</label>
    <input type="password" name="senha" required />

    <button type="submit">Cadastrar</button>
    <div class="link-login">
      Já tem conta? <a href="login.php">Entrar</a>
    </div>
  </form>
</div>
</body>
</html>