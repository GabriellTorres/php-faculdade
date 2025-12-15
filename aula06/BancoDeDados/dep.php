<?php

require_once 'conexao.php';

$pdo = null;
try{
    $pdo = criarPDO();
}catch(PDOException $e){
    echo $e->getMessage();
}

$ps = $pdo->query( 'SELECT departamento.nome AS nome, count(*) AS quantidade FROM departamento JOIN produto ON (departamento.id = produto.departamento_id) GROUP BY(nome)');

$departamentos = $ps->fetchAll();

foreach($departamentos as $departamento){
    echo $departamento->nome . " " . " Quantidade de produtos: " . $departamento->quantidade;
}