<?php

require_once('1.php');

$telefones = ["12345678911", "08004567891", "12345678", "1234567890"];
var_dump($telefones);

format($telefones);
var_dump($telefones);

function format(&$telefones){
    foreach($telefones as $i => $telefone){
        $telFormat = telFormat($telefone);
        $telefones[$i] = $telFormat;
    }
}