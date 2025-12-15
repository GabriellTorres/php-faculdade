<?php

require_once 'Calculo.php';

use cefet\Calculo;
use const cefet\{PI, INSTITUICAO};
use function cefet\media; // se a função media estivesse fora da classe Calculo, seria necessário declarar dessa forma

$c = new Calculo();
$resultado = $c->somar(10,20,30,40);

echo $resultado, PHP_EOL;

echo 'Valor de PI: ', PI, PHP_EOL;

$resultadoMedia = $c->media(10,20,30,40);

echo 'Media: ', $resultadoMedia, PHP_EOL;