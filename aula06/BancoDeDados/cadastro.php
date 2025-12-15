<?php

$pdo = null;
try{
    $pdo = new PDO(
        'mysql:dbname=aula06;host=localhost;charset=utf8',
        'root', '', [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION ]
    );
    echo 'Conectado!', PHP_EOL;
}catch( PDOException $e ){
    die('Erro ao conectar ' . $e->getMessage());
}

echo 'CADASTRO DE PRODUTOS', PHP_EOL, str_repeat('-', 50), PHP_EOL;
$codigo = readline('Código: ');
$descricao = readline('Descrição: ');
$estoque = readline('Estoque: ');
$preco = readline('Preço: ');

/*$pdo->exec(
    "INSERT INTO produto (codigo, descricao, estoque, preco)
    VALUES ('$codigo', '$descricao', $estoque, $preco )"
);*/

$ps = $pdo->prepare(
    "INSERT INTO produto (codigo, descricao, estoque, preco)
    VALUES ( :codigo, :descricao, :estoque, :preco )"
);

$ps->execute( [
        'codigo' => $codigo, 
        'descricao' => $descricao, 
        'estoque' => $estoque, 
        'preco' => $preco
    ] );

$id = $pdo->lastInsertId();
echo 'Cadastrado com id ', $id, PHP_EOL;