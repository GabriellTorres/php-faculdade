<?php

function criarPDO(){
    $arquivo = __DIR__ . '/aula08.sqlite';
    $bancoExiste = @file_exists($arquivo);

    //$pesquisa = isset($_GET[ 'pesquisa']) ? $_GET['pesquisa'] : '';
    
        $pdo = new PDO("sqlite:$arquivo");
        if( ! $bancoExiste){
    
            $sql = <<<SQL
                CREATE TABLE produto(
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    descricao TEXT,
                    preco NUMBER
                );
    
                INSERT INTO produto VALUES
                (1, 'Notebook Positivo',   1200.00  ),
                (2, 'Camisa Flamengo',      300.00  ),
                (3, 'Cadeira de Rodinha',   350.00  ),
                (4, 'Nescau',                15.00  ),
                (5, 'Teclado Logitech',     120.00  );
    
                SQL;
            $pdo->exec($sql);
        };
    
    return $pdo;
}