<?php

$dados = [ 'carro', 'carro', 'caminhão', 'caminhão', 'bicicleta',
'caminhada', 'carro', 'van', 'bicicleta', 'caminhada', 'carro',
'van', 'carro', 'caminhão' ];


$result = contabilizarOcorrencias($dados);
var_dump($result);



function contabilizarOcorrencias($dados){

    $arrayOcorrencias = [];

    foreach($dados as /*$indice =>*/ $dado){

        /*$contador = 0; 
        $comprimentoArray = sizeof($dados);
        $i = $indice;

        while($i < $comprimentoArray){
            if($dado == $dados[$i]){
                $contador++;
            }
            $i++;
        }

        $novo = ["Veiculo" => $dado, "ocorrencia" => $contador];

        if($arrayOcorrencias == null){
            array_push($arrayOcorrencias, $novo);
        }else{
            $contador = 0;
            foreach($arrayOcorrencias as $ocorrencia){
                if( $ocorrencia["Veiculo"] == $novo["Veiculo"]){
                    $contador++;
                }
            } 
            if($contador == 0){
                array_push($arrayOcorrencias, $novo);
            }
        }*/

        $encontrado = false;

        foreach($arrayOcorrencias as &$ocorrencia){
            if($ocorrencia["veiculo"] === $dado){
                $ocorrencia["ocorrencia"]++;
                $encontrado = true;
            }
        }

        if( $encontrado === false ){
            $novo = ["veiculo" => $dado, "ocorrencia" => 1];
            array_push($arrayOcorrencias ,$novo);
        }
    }

    return $arrayOcorrencias;

}