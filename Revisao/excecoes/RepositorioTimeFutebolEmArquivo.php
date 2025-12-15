<?php

require_once 'RepositorioTime.php';
require_once 'RepositorioException.php';

class RepositorioTimeFutebolEmArquivo implements RepositorioTime{

    public function adicionar( string $time ):void{
        $arquivo = __DIR__ . '/times.txt'; // __DIR__ retorna o caminho absoluto sem barra
        if( ! file_exists($arquivo)){ 
            throw new RepositorioException('Erro ao slavar o time. Repositorio inexistente');
        }

        $fp = fopen( $arquivo, 'a');
        fputs($fp, $time . PHP_EOL);
        fclose($fp);
    }
}

/*$repo = new RepositorioTimeFutebol();

do{
    $time = trim( readline(' Time (vazio p/ sair): '));
    if(empty($time)){
        break;
    }

    try{
        $repo->adicionar($time);
    }catch(RepositorioException $e){
        echo $e->getMessage(), PHP_EOL;
    }
} while ($time != '');*/