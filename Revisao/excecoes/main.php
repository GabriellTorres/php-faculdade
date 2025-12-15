<?php

require_once 'RepositorioTime.php';
require_once 'RepositorioTimeFutebolEmArquivo.php';
require_once 'RepositorioTimeFutebolEmBDR.php';

const OPCAO_ARQUIVO = 0;
const OPCAO_BANCO = 1;

function criarRepositorio(int $opcao): RepositorioTime{
  if($opcao === OPCAO_ARQUIVO){
    return new RepositorioTimeFutebolEmArquivo();
  }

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

  echo 'REPOSITORIOS: ', PHP_EOL,
      '0) Arquivo', PHP_EOL,
      '1) Banco de Dados SQLite', PHP_EOL;
  $opcao = readline('Opção: ');
  if(!is_numeric($opcao)){
    die('Opção deve ser numerica.');
  }
  $repo = criarRepositorio( (int) $opcao);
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
} while($time != '');


