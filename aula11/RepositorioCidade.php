<?php

require_once 'Cidade.php';
require_once 'RepositorioException.php';

interface RepositorioCidade{

    /**
     * Adciona uma cidade
     * @param Cidade $c
     * @return Cidade
     * @throws RepositorioException
     */

    public function adicionar( Cidade $c ): Cidade;

    /**
     * Verificar se uma cidade existe
     * @param string $nome
     * @return bool
     * @throws RepositorioException
     */
    
    public function cidadeExiste( string $nome ): bool;

    /**
     * Obter cidades
     * @return array
     * @throws RepositorioException
     */

     public function buscarTodos(): array;
    
    /**
     * Obeter uma cidade com id
     * @return Cidade
     * @throws RepositorioException
     */

     public function buscarCidade(int $id): Cidade;
}