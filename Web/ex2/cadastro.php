<?php

require_once('conexao.php');

$descricao = htmlspecialchars($_POST[ 'descricao' ] ?? '');
$preco = htmlspecialchars($_POST[ 'preco' ] ?? '');

// echo 'Enviou ', $descricao, ' e ', $preco;

$pdo = null;

try{

    $pdo = criarPDO();

    $sql = 'INSERT INTO produto(descricao, preco) VALUES (:descricao, :preco)';
    $ps = $pdo->prepare($sql);
    $ps->execute(['descricao'=> $descricao, 'preco'=> $preco]);

    echo 'Produto cadastrado com sucesso. , <a href="index.php"> Voltar</a>';

}catch(PDOException $e){
    die("Erro: " . $e);
}