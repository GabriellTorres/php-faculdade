<?php

namespace cefet;

const PI = 3.14;
const INSTITUICAO = 'CEFET/RJ';

class Calculo{

    public function somar( int ...$numeros ): int{ // ... - Spreading Operator (Operador de espalhamento)

        $soma = 0;

        foreach($numeros as $num){
            $soma += $num;
        }

        return $soma;
    }

    public function media( int ...$numeros ): float{
        $quantidadeDeElementos = count($numeros);

        return (new Calculo())->somar(...$numeros) / $quantidadeDeElementos;
    }
}
