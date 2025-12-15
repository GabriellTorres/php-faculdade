<?php

require_once 'RepositorioProdutos.php';
require_once 'ArquivoNotFoundExcption.php';

class RepositorioProdutosEmJSON implements RepositorioProdutos{

    public function adcionar(Produto $p)
    {
       $nomeArquivo = $p->getId() . ".json"; 

       $json = json_encode($p);
       file_put_contents($nomeArquivo, $json);
    }

    public function obterComId($id)
    {
        $nomeArquivo = $id . ".json";

        if(!file_exists($nomeArquivo)){
            throw new ArquivoNotFoundExcption("Arquivo não encontrado");
        }

        $dados = json_decode(file_get_contents($nomeArquivo));

        return $dados;
    }

} 