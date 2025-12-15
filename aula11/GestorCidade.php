<?php

class GestorCidade{

    public function __construct(
        private RepositorioCidade $repositorioCidade
    ){}

    public function cadastrar( array $dados ): void{
        $cidade = new Cidade( 0,$dados['nome'] ?? '' );
        $existe = $this->repositorioCidade->cidadeExiste( $cidade->nome );
        if( $existe ){
            throw new DomainException( 'Essa cidade já existe.' );
        }
        $this->repositorioCidade->adicionar( $cidade );
    }

    public function obterCidades(): array{

        return $this->repositorioCidade->buscarTodos();
        
    }

    public function obterCidade(int $id): Cidade{

        $cidade = $this->repositorioCidade->buscarCidade($id);
        if( $cidade === null){
            throw new DomainException( 'Essa cidade já existe.' );
        }
        return $cidade;
    }
}