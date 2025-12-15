<?php

class Produto implements JsonSerializable{

    private $id;

    private $descricao;

    public function __construct( $id = 0, $descricao = ' '){
        $this->setId($id);
        $this->setDescricao($descricao);
    }

    public function getId(){
        return $this->id;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function getDescricao(){
        return $this->descricao;
    }

    public function setDescricao($descricao){
        $this->descricao = $descricao;
    }

    public function validar($id, $descricao){

        if($id < 0){
            throw new ProdutoExcption("Id deve ser um numero inteiro não negativo");
        }

        if(strlen($descricao) < 2 || strlen($descricao) > 100){
            throw new ProdutoExcption("Descrição do produto deve ter de 2 a 100 caracteres");
        }

        $valido = sprintf("id: %d, descricao: %s", $id, $descricao);
        return true;
    }

    public function jsonSerialize(): mixed
    {
        return get_object_vars($this);
    }
    
}