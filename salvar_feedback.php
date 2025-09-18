<?php
session_start();
var_dump($_POST);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim(htmlspecialchars($_POST["nome"]));
    $nota = intval($_POST["nota"]);
    $mensagem = trim(str_replace(["\r", "\n", " "], ' ', $_POST["mensagem"]));

    if ($nome && $nota && $mensagem) {
        $linha = "$nome|$nota|$mensagem" . PHP_EOL;
        file_put_contents("feedbacks.txt", $linha, FILE_APPEND);
    }
    header("Location: feedback.php");
    exit();
}
?>