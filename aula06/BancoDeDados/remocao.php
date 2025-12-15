<?php

require_once 'conexao.php';

$pdo = null;

try{
    $pdo = criarPDO();
}catch( PDOException $e){
    echo 'Erro ao conectar: ' . $e->getmessage();
}


    $ps1 = $pdo->prepare(
        'SELECT * FROM produto'
    );
    $ps1->execute();
    $produtos = $ps1->fetchAll();
    foreach($produtos as $p){
        echo $p['id'], ' ', $p[ 'codigo' ], ' ', $p[ 'descricao' ], ' ', $p[ 'estoque'] , ' ', $p['preco'], PHP_EOL;
    }



    $id = readline("Id: ");
    $ps2 = $pdo->prepare(
        'DELETE FROM produto WHERE id = ?'
    );

    $ps2->execute([ $id ]);
    if( $ps2->rowCount() > 0){
        echo 'Removido com sucesso';
    }else{
        echo 'Remoção não foi feita';
    }

