<?php

require_once 'RepositorioTime.php';
require_once 'RepositorioTimeFutebolEmArquivo.php';
require_once 'RepositorioTimeFutebolEmBDR.php';

const OPCAO_ARQUIVO = 0;
const OPCAO_BANCO = 1;

function criarRepositorio(int $opcao): RepositorioTime{

    $arquivo = __DIR__ . '/banco6.sqlite';
    $arquivoExiste = file_exists($arquivo);
    $pdo = new PDO("sqlite:{$arquivo}");
    if(!$arquivoExiste){
      $sql = <<< 'SQL'
        CREATE TABLE time (
          id INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
          nome TEXT NOT NULL UNIQUE
        );

      SQL;
      $pdo->exec($sql);
    }

    $repo = new RepositorioTimeFutebolEmBDR($pdo);
    return $repo;
}


  $times = [];
  do{
    $time = trim(readline('Time: (vazio p/ sair) '));
    if(empty($time)){
      break;
    }
    try{
      $repo->adicionar($time);
    }catch(RepositorioException $e){
      echo $e->getMessage(), PHP_EOL;
   }

   $times [] = $time;
} while($time != '');



