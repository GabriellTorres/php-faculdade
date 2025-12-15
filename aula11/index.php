<?php

require_once('RepositorioCidadeEmBDR.php');
require_once('RepositorioCidade.php');
require_once('GestorCidade.php');


$url = trim($_SERVER[ 'REQUEST_URI'],"/");
$method = $_SERVER[ 'REQUEST_METHOD' ];

$partes = explode("/",$url);

$gestor = null;

try{
    $db = __DIR__ .'/banco.sqlite';
    $pdo = new PDO("sqlite:$db");
    $repositorio = new RepositorioCiadeEmBDR( $pdo );
    $gestor = new GestorCidade( $repositorio );
}catch(Exception $e){
    http_response_code( 500 );
    echo $e->getMessage();
    die();
}


// Cadastro
if( $method == 'POST' && $url = 'cidades'){

    $cabecalhos = getallheaders(); // Retorna um array de cabeçalhos

    if(($cabecalhos['Content-Type'] ?? '') !== 'application/json'){
        http_response_code( 415 ); // Invalid Media Type
        die("Formato não suportado. Precisa ser JSON");
    }

    $corpo = file_get_contents('php://input');
    $dados = json_decode( $corpo, true );

    if($dados === null){
        http_response_code( 415 ); // Invalid Media Type
        die("O JSON enviado não esta correto");
    }

    try{
        $gestor->cadastrar($dados);
        http_response_code(201);
        die('Cadastro.');
    }catch ( RepositorioException $e){
        http_response_code(500);
        die( $e->getMessage());
    }catch( DomainException $e ){
        http_response_code(400);
        die( $e->getMessage());
    }catch( Exception $e ){
        http_response_code(500);
        die( $e->getMessage());
    }
}
else if($method === 'GET' && $url === 'cidades'){

    /*$cabecalhos = getallheaders();

    if(($cabecalhos['Content-Type'] ?? '') !== 'application/json'){
        http_response_code(500)
    }*/
    $cidades = null;
    try{
        $cidades = $gestor->obterCidades();
        http_response_code(200);
        header("Content-Type: application/json");
        echo json_encode($cidades);
    }catch( RepositorioException $e ){
        http_response_code(500);
        die( $e->getMessage());
    }catch( DomainException $e ){
        http_response_code(400);
        die( $e->getMessage());
    }catch( Exception $e ){
        http_response_code(500);
        die( $e->getMessage);
    }


}
else if($method === 'GET' && ($partes[0] ?? '' === 'cidades') && (is_numeric($partes[1] ?? ''))){
    $cidade = null;
    try{
        $cidade = $gestor->obterCidade($partes[1]);
        http_response_code(200);
        header("Content-Type: application/json");
        echo json_encode($cidade);
    }catch( RepositorioException $e ){
        http_response_code(500);
        die( $e->getMessage());
    }catch( DomainException $e ){
        http_response_code(400);
        die( $e->getMessage());
    }catch( Exception $e ){
        http_response_code(500);
        die( $e->getMessage);
    }
}
else{
    http_response_code(400);
    die("Url incorreta");
}
    