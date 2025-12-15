<?php

require_once 'ConversivelParaArray.php';

class Telefone{

    use ConversivelParaArray;

    public function __construct(
        public readonly string $ddd,
        public readonly string $numero
    ){}

}

$tel = new Telefone('22', '2527-1727');
$telArray = $tel->paraArray();
var_dump($telArray);
print_r($telArray);