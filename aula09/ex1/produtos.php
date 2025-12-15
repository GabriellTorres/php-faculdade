<?php

require_once ('conexao.php');

function gerarLinhasProdutos(){

    $pesquisa = isset($_GET[ 'pesquisa']) ? $_GET['pesquisa'] : '';

    //$arquivo = __DIR__ . '/aula08.sqlite';
    //$bancoExiste = @file_exists($arquivo);

    $pdo = null;


    try{
       
        $pdo = criarPDO();

        $sql2 = 'SELECT * FROM produto';
        $parametros = [];
        if( ! empty($pesquisa)){

            if( is_numeric($pesquisa)){
                $sql2 .= ' WHERE preco <= ?';
                $parametros = [ $pesquisa ];
            }else{
                $sql2 .= ' WHERE descricao LIKE ?';
                $parametros = ['%' . $pesquisa . '%'];
            }
        }
    
        $ps = $pdo->prepare( $sql2 );
        $ps->execute( $parametros );
    
        foreach($ps as $p){ 
    
            echo <<<HTML
            <tr>
                <td>$p[id]</td>
                <td>$p[descricao]</td>
                <td>$p[preco]</td>
                <td><a href="remover.php?id={$p['id']}" > Remover</a></td>
                <td><a href="form-alterar.php?id={$p['id']}" > Alterar </a></td>
            </tr>
            HTML;
    
        }
    }catch( PDOException $e){
        die('Deu ruim');
    }
}