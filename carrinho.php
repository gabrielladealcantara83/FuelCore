<?php
session_start();

// Produtos simulados
$produtos = [
    1 => ["nome" => "Filtro de Ar K&N", "preco" => 469.99],
    2 => ["nome" => "Volante Drift Pro", "preco" => 699.99],
    3 => ["nome" => "Kit Turbo 2.0", "preco" => 4.199],
    4 => ["nome" => "Escape Titânio", "preco" => 249.99],
    5 => ["nome" => "SuperCharger V8 Mustang", "preco" => 19750.98],
   
    6 => ["nome" => "Kit Limpeza", "preco" => 264.99],
    7 => ["nome" => "Pinceis Lavagem", "preco" => 49.90],
    8 => ["nome" => "Kit Limpeza Iniciante", "preco" =>  149.90],
    9 => ["nome" => "Pano Limpeza", "preco" => 14.90],

    10 => ["nome" => "Aerofolio", "preco" => 199.99],
    11 => ["nome" => "Aerofolio BMW", "preco" => 529.99],
    12 => ["nome" => "Capa Protetora", "preco" => 149.99],

    13 => ["nome" => "Roda Vermelha e Preta 4x", "preco" => 8499.99],
    14 => ["nome" => "Roda Dourada e Vermelha 4x", "preco" => 7999.99],
    15 => ["nome" => "Roda Prata 4x", "preco" => 8499.99],
];

// Inicializa o carrinho
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// Adicionar
if (isset($_GET['acao']) && $_GET['acao'] === 'adicionar') {
    $id = (int)$_GET['id'];
    if (isset($produtos[$id])) {
        if (isset($_SESSION['carrinho'][$id])) {
            $_SESSION['carrinho'][$id]['quantidade']++;
        } else {
            $_SESSION['carrinho'][$id] = [
                "nome" => $produtos[$id]["nome"],
                "preco" => $produtos[$id]["preco"],
                "quantidade" => 1
            ];
        }
    }
}

// Remover
if (isset($_GET['acao']) && $_GET['acao'] === 'remover') {
    $id = (int)$_GET['id'];
    if (isset($_SESSION['carrinho'][$id])) {
        unset($_SESSION['carrinho'][$id]);
    }
} if (isset($_SERVER['HTTP_REFERER'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
} else {
    header("Location: ver_carrinho.php");
}
exit();
?>