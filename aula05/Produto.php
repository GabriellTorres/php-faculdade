<?php
require_once "Indentificavel.php";
require_once "ConverivelParaString.php";

class Produto implements JsonSerializable{

    use Indentificavel;
    use ConverivelParaString;

    private $descricao;

    public function __construct($id = 0, $descricao = "")
    {
        $this->setId($id);
        $this->setDescricao($descricao);
    }

    public function getDescricao(){
        return $this->descricao;
    }

    public function setDescricao($descricao){
        $this->descricao = $descricao;
    }

    public function jsonSerialize(): mixed
    {
        return get_object_vars($this);
    }
}