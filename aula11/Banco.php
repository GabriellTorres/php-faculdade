<?php

$db = __DIR__ . '/banco.sqlite';
$pdo = new PDO("sqlite:$db");

$sql = <<<'SQL'
    CREATE TABLE cidade (
        id   INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT UNIQUE
    )
SQL;

$pdo->exec( $sql );