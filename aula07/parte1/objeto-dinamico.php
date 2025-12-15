<?php

$contato = new stdClass(); //objeto sem criar uma classe
$contato->nome = 'João';
$contato->telefone = '98888-7777';

var_dump( $contato );

$c = (array) $contato;

var_dump( $c );

$contato2 = (object) $c;
var_dump( $contato2 );