<?php

require_once 'model/Livro.php';

interface LivroRepository{

    public function obterTodos() :array ;

    public function obterUm(int $id);

    public function criar(Livro $livro);

    public function atualizar(Livro $livro);
    
    public function deletar(Livro $livro);
}