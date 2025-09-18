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
  <title>Feedback - FuelCore Style</title>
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
      <a href="contato.php">Contato</a>
      <a href="feedback.php" class="active">Feedback</a>
    </nav>

    <main>
      <h1 class="titulo-pagina">🗣️ Feedback</h1>
      <p>Ajude-nos a melhorar! Deixe seu comentário abaixo.</p>

      <div class="form-feedback">
            <form action="salvar_feedback.php" method="post">
          <label for="nome">Nome:</label>
          <input type="text" id="nome" name="nome" required>

          <label for="nota">Nota:</label>
          <select id="nota" name="nota" required>
            <option value="5">⭐⭐⭐⭐⭐ - Excelente</option>
            <option value="4">⭐⭐⭐⭐ - Bom</option>
            <option value="3">⭐⭐⭐ - Regular</option>
            <option value="2">⭐⭐ - Ruim</option>
            <option value="1">⭐ - Péssimo</option>
          </select>

          <label for="mensagem">Mensagem:</label>
          <textarea id="mensagem" name="mensagem" rows="4" required></textarea>
          <button type="submit" class="btn">Enviar Feedback</button>
        </form>
      </div>

   <div class="feedbacks">
  <h3>💬 Feedbacks Recentes</h3>
  <p class="descricao-feedbacks">Veja o que nossos clientes estão dizendo sobre a FuelCore Style.</p>

<?php
if (file_exists("feedbacks.txt")) {
    $linhas = file("feedbacks.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $linhas = array_values($linhas); // Garante índices corretos
    $total = count($linhas);

    for ($i = $total - 1; $i >= 0; $i--) {
        list($nome, $nota, $mensagem) = explode("|", $linhas[$i], 3);
        echo "<div class='feedback-item'>";
        echo "<strong>" . htmlspecialchars($nome) . "</strong>";
        echo "<p class='avaliacao'>" . str_repeat("⭐", intval($nota)) . "</p>";
        echo "<p>" . nl2br(htmlspecialchars($mensagem)) . "</p>";
        echo "<a href='editar_feedback.php?id=$i' class='btn-feedback editar'>✏️</a> ";
        echo "<a href='delete_feedback.php?id=$i' class='btn-feedback remover'>🗑</a>";
        echo "</div>";
    }
}
?>
</div>

      </div>
    </main>
  </div>
</body>
</html>