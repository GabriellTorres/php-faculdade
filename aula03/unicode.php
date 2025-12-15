<?php

echo strlen('Pelé'), PHP_EOL; //Quantidade de bytes e + ´ da 5 bytes
echo mb_strlen('Pelé'), PHP_EOL; //conta é como um caracter apenas

//windows + . para adcionar emoji
echo strlen('😒'), PHP_EOL;
echo mb_strlen('😒'), PHP_EOL;

echo str_replace('Nova Friburgo', 'NF', 'CEFET Nova Friburgo'), PHP_EOL;

echo mb_strpos( 'CEFET Nova Friburgo' , 'Nova' ), PHP_EOL;
var_dump( mb_strpos( ' CEFET Nova Friburgo ', 'X' ));

$valor = readline( 'Valor: ');
echo empty( $valor )? 'Vazio' : 'Não vazio', PHP_EOL;

$conteudo = "\t Hello World\n ";
echo $conteudo, PHP_EOL;
$conteudo = trim($conteudo); // Remover tabulações, espaços, pulos de linhas
var_dump( $conteudo );