<?php

require_once 'RepositorioContatos.php';
require_once 'Contato.php';

class RepositorioContatosEmCSV implements RepositorioContatos{

    private $arquivo;

    public function __construct($arquivo){

        $this->arquivo = $arquivo;

    }

    public function obterContatos(){
        $conteudo = file_get_contents( $this->arquivo);
        $linhas = explode("\n", $conteudo); // Quebra em linhas
        array_shift($linhas); // Remove a primeira limha
        array_pop($linhas); // Remove a ultima linha que está vazia

        $cotatos = [];

        foreach($linhas as $linha){
            [ $nome, $telefone ] = explode(';', $linha); //Obetem o nome e o telefone de cada linha]
            $c = new Contato($nome, $telefone);
            $contatos[]= $c;

        }
        return $contatos;
    }
    
    public function adcionarContatos( Contato $c){

        $string = sprintf("%s;%s\n", $c->getNome(), $c->getTelefone());

        file_put_contents('contatos.csv', $string, FILE_APPEND);
    }
}