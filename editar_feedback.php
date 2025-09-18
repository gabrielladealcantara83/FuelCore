<?php
session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : -1;
$arquivo = "feedbacks.txt";

// Carrega os feedbacks
$linhas = file_exists($arquivo) ? file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];

if ($id < 0 || $id >= count($linhas)) {
    echo "Feedback não encontrado.";
    exit;
}

// Se enviou o formulário, salva a alteração
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $nota = $_POST['avaliacao'];
    $mensagem = str_replace(["\r", "\n", "|"], ' ', $_POST['texto']); // Limpa caracteres proibidos

    $linhas[$id] = "$nome|$nota|$mensagem";
    file_put_contents($arquivo, implode(PHP_EOL, $linhas));
    header("Location: feedback.php");
    exit;
}

// Pega os dados atuais para mostrar no formulário
list($nome, $nota, $mensagem) = explode("|", $linhas[$id]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Editar Feedback</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
<div class="editar_feedback-container">
<form method="post">
    <input type="hidden" name="nome" value="<?php echo htmlspecialchars($nome); ?>">
    <label>Feedback:</label>
    <textarea name="texto" required><?php echo htmlspecialchars($mensagem); ?></textarea>
    <label>Avaliação:</label>
    <select name="avaliacao">
        <option value="1" <?php if($nota==1) echo 'selected'; ?>>1</option>
        <option value="2" <?php if($nota==2) echo 'selected'; ?>>2</option>
        <option value="3" <?php if($nota==3) echo 'selected'; ?>>3</option>
        <option value="4" <?php if($nota==4) echo 'selected'; ?>>4</option>
        <option value="5" <?php if($nota==5) echo 'selected'; ?>>5</option>
    </select>
    <button type="submit">Salvar</button>
</form>
</div>
</body>
</html>
