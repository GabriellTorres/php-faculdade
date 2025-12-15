<?php

/*$tel = "12345678";
$char = explode(" ","$tel); NÂO FUNCIONA

var_dump($char);*/ 

/*$x = [];

$y = ["morte" => 11, "nome" => "fulano"];
$z = ["morte" => 12, "nome" => "Beltrano"];

array_push($x, $y, $z);

var_dump($x);*/
/*
$inventores = [
[ "nome" => 'Albert', "sobrenome" => 'Einstein', "nasc" => 1879,
"morte" => 1955 ],
[ "nome" => 'Isaac', "sobrenome" => 'Newton', "nasc" => 1643,
"morte" => 1727 ],
[ "nome" => 'Galileo', "sobrenome" => 'Galilei', "nasc" => 1564,
"morte" => 1642 ],
[ "nome" => 'Nicolaus', "sobrenome" => 'Copernicus', "nasc" => 1473,
"morte" => 1543 ],
[ "nome" => 'Ada', "sobrenome" => 'Lovelace', "nasc" => 1815,
"morte" => 1852 ]
];*/

//$x = $inventores["sobrenome"];

/*$teste = [1,2];
$seraAdcionado = [3,5,6,2];

array_push($teste, $seraAdcionado);
var_dump($teste);*/

$telefone = readline("Telefone: ");
var_dump($telefone);
$numeric = is_numeric($telefone);
var_dump($numeric);