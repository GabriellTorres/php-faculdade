<?php

function criarPDO(): PDO{
    $arquivo = __DIR__ . '/banco3.sqlite';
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

    return $pdo;
}