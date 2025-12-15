<?php

interface RepositorioProdutos{

    public function obterComId($id);

    public function adcionar(Produto $p);
}