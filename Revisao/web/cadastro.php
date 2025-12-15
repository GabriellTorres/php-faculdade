<?php

require_once 'Conexao.php';
require_once 'RepositorioTimeFutebolEmBDR.php';

$nome = htmlspecialchars( $_POST['nome'] ?? '');

if(mb_strlen($nome) < 2 ){
    http_response_code( 400 ); //Bad request
    echo "O nome deve ter pelo menos 2 caracteres. ", PHP_EOL;
    die();
}

try{
    $repo = new RepositorioTimeFutebolEmBDR( criarPDO() );
    $repo->adicionar( $nome );
    http_response_code(201);
    echo 'Cadastrado com sucesso! <a href="Times.php"> Voltar </a>';
}catch(Exception $e){
    http_response_code(500);
    echo e->getMessage();
}