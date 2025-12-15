<?php

require_once 'conexao.php';

$pdo = null;

try{
    $pdo = criarPDO();
}catch(PDOException $e){
    echo 'Erro ao conectar: ' . $e->getMessage();
}

$ps = $pdo->query('SELECT * FROM produto');
$produtos = $ps->fetchAll();

foreach($produtos as $produto){
    echo $produto->codigo . ' ' . $produto->descricao . ' ' . $produto->estoque, PHP_EOL;
}

$codigo = readline("Digite o código do produtod que deseja alterar o estoque: ");
$qtd = readline("Qauntidade que deseja adcionar ao estoque: ");

$ps2 = $pdo->prepare(
    'UPDATE produto SET estoque = estoque + :quantidade'
);

$ps2->execute( [ 'quantidade' => $qtd ] );

