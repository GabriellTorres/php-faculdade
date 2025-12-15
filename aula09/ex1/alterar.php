<?php

    require_once('conexao.php');

    var_dump( $_POST );

    $id = htmlspecialchars($_POST['id'] ?? '' );
    $descricao = htmlspecialchars($_POST['descricao'] ?? '' );
    $preco = htmlspecialchars($_POST['preco'] ?? '' );

    if(! is_numeric( $id ) ){
        http_response_code(400); // Bad Content
        die(' Informe o id com um numero válido. ');
    }

    if( $id < 0){
        http_response_code(400); // Bad Content
        die(' O id deve ser um numero positivo. ');
    }

    $atualizou = false;

    try{
        $pdo = criarPDO();
        $ps = $pdo->prepare('UPDATE produto SET descricao = :descricao, preco = :preco WHERE id = :id');
        $ps->execute([':descricao'=>$descricao, ':preco'=>$preco, ':id'=>$id]);

        $atualizou = $ps->rowCount() > 0;


    }catch(PDOException $e){
        http_response_code(500);
        die("Erro interno " . $e->getMessage());
    }

    if($atualizou){
        header('Location: index.php');
        die();
    }else{
        http_response_code(404); //Not Found

        $html = <<< HTML
        Id $id não encotrado.
        <a href="index.php"> Voltar </a>
        HTML;

        die( $html );
    }


