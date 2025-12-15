<?php

//implode e explode

/*$nomes = ['Ana', 'Bia', 'Carla'];
$string = implode( ';', $nomes);
echo $string, PHP_EOL;
var_dump( $string);

$nomes2 = explode(';', $string);
var_dump( $nomes2);

// Manipulando array

$nomes = [];
array_push( $nomes, 'Geronimo');
array_push( $nomes, 'Miguel');
array_push( $nomes, 'Amanda');
var_dump( $nomes);

array_pop( $nomes);
var_dump( $nomes);

array_shift( $nomes);
var_dump( $nomes);

array_unshift( $nomes, 'Amanda');
var_dump( $nomes);*/

$telefone = "22996344825";
$ddd = substr($telefone, 0, 2);
$primeiraParte = substr($telefone, 2,5);
$segundaParte = substr($telefone, 7,4);
var_dump($ddd);
var_dump($primeiraParte);
var_dump($segundaParte);


$telefone2 = "996344825";
$primeiraParte2 = substr($telefone2,0,5);
$segundaParte2 = substr($telefone2,5,4);
var_dump($primeiraParte2);
var_dump($segundaParte2);