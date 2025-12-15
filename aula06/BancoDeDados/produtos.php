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


$ps = $pdo->query('SELECT * FROM produto WHERE estoque >= 20 AND estoque <= 100');      //retornar um objeto PDOStatement ou false;
$produtos = $ps->fetchAll();                                                            // buscar todos os dados da tabela, Retorna uma matriz de linhas e colunas
foreach ( $produtos as $p){                                                             // forEach para navegar na matriz
    echo $p[ 'codigo' ], ' ', $p[ 'descricao' ], ' ', $p[ 'estoque'] , ' ', $p['preco'], PHP_EOL;
}