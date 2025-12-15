<?php

require_once 'Contato.php';
require_once 'RepositorioContatos.php';
require_once 'RepositorioContatosEmCSV.php';
require_once 'RepositorioContatosEmJson.php';

function imprimirContatos( RepositorioContatos $repo){
    $contatos = $repo->obterContatos();
    foreach( $contatos as $c){
        echo $c, PHP_EOL;
    }
}

function addContato( RepositorioContatos $repo){
    $nome = readline("Digite o nome: ");
    $telefone = readline("Digite o telefone: ");

    $c = new Contato($nome, $telefone);
    validarContato($c);

    $repo->adcionarContatos($c);
}

function validarContato( Contato $c){
    $problemas = $c->validaContato();

    if( !empty($problemas)){
        echo "Contato inválido", PHP_EOL;
        foreach( $problemas as $p){
            echo "- ", $p, PHP_EOL;
        }
        exit(1);
    }  
    
    echo "Contato válido", PHP_EOL;
}

// $c = new Contato( 'Ana', '999999999' );
// echo $c->getNome(), ' ', $c->getTelefone(), PHP_EOL;
// echo $c, PHP_EOL;
// var_dump( $c );

$repositorio = new RepositorioContatosEmJson('contatos.json');

addContato($repositorio);

//imprimirContatos($repositorio);