<?php

$id = 1;
$nomeArquivo = $id . ".json"; 
echo $nomeArquivo;

$dados = json_decode(file_get_contents("3.json"));

var_dump($dados);

$id = $dados->id;
var_dump($id);

$descricao = $dados->descricao;
var_dump($descricao);