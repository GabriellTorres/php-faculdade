<?php

// 3) Modifique o método getTelefone() para retornar
// telefone formatado como nos exemplos abaixo:
// - com DDD, ex "22988887777" -> "(22) 98888-7777"
//    - sem DDD, ex   "988887777" ->      "98888-7777"

class Contato{

    private $nome;
    private $telefone;

    public function __construct( $nome = '', $telefone = ''){

        $this->nome = $nome;
        $this->telefone = $telefone;
    }

    public function getNome() { return $this->nome; }

    public function getTelefone() { 

        // xx998887777 == (xx) 98888-7777
        $telefoneFormat = null;
        $tamanhoTel = strlen($this->telefone);
        $ddd = null;
        $primeiraParte = null;
        $segundaParte = null;

        if($tamanhoTel === 11){
            $ddd = substr($this->telefone, 0, 2);
            $primeiraParte = substr($this->telefone,2,5);
            $segundaParte = substr($this->telefone,7,4);
            $telefoneFormat = sprintf("(%d) %d-%d", $ddd,$primeiraParte,$segundaParte);
        }else if($tamanhoTel === 9){
            $primeiraParte = substr($this->telefone,0,5);
            $segundaParte = substr($this->telefone,5,4);
            $telefoneFormat = sprintf("%d-%d", $primeiraParte,$segundaParte);
        }
        else{
            exit;
        }

        return $telefoneFormat; 
    }

    public function __toString(){
        return $this->nome . ' ' . $this->telefone;
    }

    public function validaContato(){
        $problemas = [];

        $tamanhoNome = strlen($this->nome);
        $tamanhoTelefone = strlen($this->telefone);

        if($tamanhoNome < 2 || $tamanhoNome > 60){
            array_push($problemas, "Nome deve ter entre 2 e 50 caracteres");
        }

        if($tamanhoTelefone != 9 && $tamanhoTelefone != 11){
            array_push($problemas, "Telefone deve ter entre 9 e 11 caracteres");
        }

        if(!is_numeric($this->telefone)){
            array_push($problemas, "Telefone deve conter apenas números");
        }

        return $problemas;
    }
}