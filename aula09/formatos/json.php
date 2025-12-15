<?php

$produtos = [

    ['descricao' => 'Mouse Xpto', 'preco'=> 100.00],
    ['descricao' => 'Teclado Acme', 'preco'=> 80.00]
];

header('Content-Type: application/json');
$json = json_encode( $produtos);
header('Content-Length ' .strlen($json));
echo $json;