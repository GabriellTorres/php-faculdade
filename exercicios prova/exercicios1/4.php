<?php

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
];


$invs = sobrenome_TempoDeVida($inventores);
var_dump($invs);

$media = mediaAnosVivos($inventores);
echo "media de anos vividos: ", $media, PHP_EOL;

$vivosNoSeculo = seculo($inventores, 19);
var_dump($vivosNoSeculo);

ordenarPorSobrenome($inventores);
var_dump($inventores);



function sobrenome_TempoDeVida($inventores){

    $invs = [];

    foreach($inventores as $inventor){
        $viveu = $inventor["morte"] - $inventor["nasc"];
        $novo = ["sobrenome" => $inventor["sobrenome"], "viveu" => $viveu];
        array_push($invs, $novo);
    }

    return $invs;
}

function mediaAnosVivos($inventores){
    $somatoriosAnos = 0;

    foreach($inventores as $inventor){
        $viveu = $inventor["morte"] - $inventor["nasc"];
        $somatoriosAnos = $somatoriosAnos + $viveu;
    }

    $comprimentoArray = sizeof($inventores);
    return $somatoriosAnos/$comprimentoArray;
}

function seculo($inventores, $x){
    $vividosNoSeculo = [];
    $ano = $x-1;

    foreach($inventores as $inventor){
        if($ano == substr($inventor["nasc"],0,2) || $ano == substr($inventor["morte"],0,2)){
            array_push($vividosNoSeculo, $inventor);
        }
    }

    return $vividosNoSeculo;
}

function ordenarPorSobrenome(&$inventores){
    sort($inventores["sobrenome"]);
}