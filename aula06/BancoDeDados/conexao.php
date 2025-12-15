<?php

function criarPDO(){
    try{
        $pdo = new PDO(
            'mysql:dbname=aula06;host=localhost;charset=utf8',
            'root', '', [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION ]
        );
        echo 'Conectado!', PHP_EOL;
        return $pdo;
    }catch( PDOException $e ){
        die('Erro ao conectar ' . $e->getMessage());
    }
    
}