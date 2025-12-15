<?php

require_once 'Produto.php';
require_once 'ProdutoExcption.php';
require_once 'RepositorioProdutos.php';
require_once 'RepositorioProdutosEmJSON.php';

$id = readline("Id do produto: ");
$descricao = readline("Descrição do Produto: ");

$p = $p = new Produto();

try{
    $p->validar($id, $descricao);
    $p->setId($id);
    $p->setDescricao($descricao);
}catch(ProdutoExcption $e){
    echo $e->getMessage(), PHP_EOL;
}catch(RuntimeException $e){
    echo $e->getMessage(), PHP_EOL;
}catch(Exception $e){
    echo $e->getMessage(), PHP_EOL;
}


/*echo 'id: ', $p->getId(), PHP_EOL;
echo 'descricao: ', $p->getDescricao(), PHP_EOL;*/

$rpJson = new RepositorioProdutosEmJSON();

adcionarProduto($rpJson, $p);

$produtoString = obterProdutoComid($rpJson, $p);

echo $produtoString, PHP_EOL;


function adcionarProduto(RepositorioProdutos $rp, Produto $p){

    $rp->adcionar($p);
    
}

function obterProdutoComid(RepositorioProdutos $rp, Produto $p){
    
    try{
        $dados = $rp->obterComId($p->getId());
    }catch(ArquivoNotFoundExcption $e){
        echo $e->getMessage();
    }catch(RuntimeException $e){
        echo $e->getMessage();
    }catch(Exception $e){
        echo $e->getMessage();
    }

    return sprintf("id: %s, Descrição: %s",$dados->id,   $dados->descricao);

}