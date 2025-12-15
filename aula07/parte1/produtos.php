<?php
require_once 'conexao.php';
require_once 'Produto.php';

$pdo = null;
try{
    $pdo = criarPDO();
} catch (PDOException $e){
    die( 'Erro: ' . $e->getMessage());
}

$ps = $pdo->prepare('SELECT * FROM produto');
$ps->execute();


//Como array, um a um
foreach( $ps as $p ){
    echo "\n{$p['descricao']}";
}

echo "\n", str_repeat('-', 50);

//Como array um a um manualmente
$ps->execute();
while( ($p = $ps->fetch()) != false){
    echo "\n{$p['descricao']} - R$ $p[preco]"; 
}

echo "\n", str_repeat('-', 50);

//Como um objeto, um a um manualmente
$ps->execute();
while( ($p = $ps->fetchObject()) !== false){
    echo "\n{$p->descricao} - R$ {$p->preco}";
}

echo "\n", str_repeat('-', 50);

//Como um objeto produto, um a um manualmente
$ps->setFetchMode( PDO::FETCH_CLASS, 'Produto'); // indica como vai pegar os registros da tabela
                                                 // Só funciona com atributos públicos
                                                 // Nomes deve casar

$ps->execute();
while( ($p = $ps->fetch()) !== false){
    echo "\n{$p->descricao} - R$ {$p->preco} ", get_class($p);
}


