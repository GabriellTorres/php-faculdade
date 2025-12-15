<?php

require_once('RepositorioCidadeEmBDR.php');
require_once('RepositorioCidade.php');
require_once('GestorCidade.php');

echo 'Cadastro de cidade', PHP_EOL;

$cidade = [];
$cidade['nome'] = readline('Nome: ');


try{
    $db = __DIR__ .'/banco.sqlite';
    $pdo = new PDO("sqlite:$db");
    $repositorio = new RepositorioCiadeEmBDR( $pdo );
    $gestor = new GestorCidade( $repositorio );
    $gestor->cadastrar( $cidade );
    echo 'Cadastrado';

}catch( Exception $e ){
    echo $e->getMessage();
}