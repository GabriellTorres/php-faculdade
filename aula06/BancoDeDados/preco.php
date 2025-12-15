<?php

require_once 'conexao.php';

$pdo = null;

try{
    $pdo = criarPDO();
}catch( PDOException $e){
    echo 'Erro ao conectar: ' . $e->getMessage();
}

$percentual = readline("Percentual (%): ");

$ps = $pdo->prepare(

   'UPDATE produto SET preco = preco + (preco * :percentual/100)'

);

$ps->execute( ['percentual' => $percentual ]);
