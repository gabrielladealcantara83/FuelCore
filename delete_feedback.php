<?php
session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : -1;
$arquivo = "feedbacks.txt";

// Carrega os feedbacks
$linhas = file_exists($arquivo) ? file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];

if ($id < 0 || $id >= count($linhas)) {
    header("Location: feedback.php");
    exit;
}

// Remove o feedback da lista
unset($linhas[$id]);
file_put_contents($arquivo, implode(PHP_EOL, array_filter($linhas, 'strlen')));

header("Location: feedback.php");
exit;
?>