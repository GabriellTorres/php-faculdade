<?php

require_once('conexao.php');
require_once('id.php');

$id = obterId();

echo 'Id', $id, ' válido. ';

$removeu = false;

try{
    $pdo = criarPDO();
    $ps = $pdo->prepare( 'DELETE FROM produto WHERE id=:id' );
    $ps->execute([ ':id'=>$id ]);

    $removeu = $ps->rowCount() > 0;

}catch(Exception $e){
    http_response_code(500);
    die("Erro ao tentar remover o prduto");
}

if($removeu){
    header('Location: index.php'); //Redirecionar usuário
    die();
}else{
    http_response_code(404); //Not Found

    $html = <<< HTML
    Id $id não encotrado.
    <a href="index.php"> Voltar </a>
    HTML;

    die( $html );
}
