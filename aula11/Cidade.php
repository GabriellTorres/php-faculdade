<?php

class Cidade{
    


    public function __construct(
        public readonly int $id,
        public readonly string $nome
    ){
        $this->validar($id, $nome);
    }

    private function validar( int $id, string $nome) :void{

        if( $id < 0 ){
            throw new DomainException('O id deve ser um numero não-negativo.');
        }

        $tamanhoNome = mb_strlen($nome);
        if( $tamanhoNome < 2 || $tamanhoNome > 60 ){
            throw new DomainException('O nome deve ter de 2 a 60 caracteres.');
        }
    }
}