<?php
include("conexao.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        if (password_verify($senha, $usuario["senha"])) {
            $_SESSION["usuario"] = $usuario["nome"];
            header("Location: home.php");
            exit();
        } else {
            $erro = "Senha incorreta!";
        }
    } else {
        $erro = "Usuário não encontrado!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Login</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
<div class="container">
  <form action="login.php" method="POST">
    <h2>Login</h2>
    <?php if (isset($erro)) echo "<p style='color:red'>$erro</p>"; ?>
    <label>Email</label>
    <input type="email" name="email" required />

    <label>Senha</label>
    <input type="password" name="senha" required />

    <button type="submit">Entrar</button>
    <div class="link-login">
      Não tem conta? <a href="cadastro.php">Cadastre-se</a>
    </div>
  </form>
</div>
</body>
</html>