<?php

// 4) Crie uma classe RepositorioContatosEmJSON, que implemente a interface
//   RepositorioContatos armazenando os contatos em um arquivo "contatos.json".
//   Modifique main.php para usar essa classe no lugar da antiga.

//   DICA: Use json_decode e json_encode na solução.

require_once 'RepositorioContatos.php';

class RepositorioContatosEmJson implements RepositorioContatos{

    private $caminhoArq;

    public function __construct($caminhoArq) {
        $this->caminhoArq = $caminhoArq;
    }


    public function obterContatos(){

        if (! file_exists($this->caminhoArq)) {
            return;
        }

        $contatos = json_decode(file_get_contents($this->caminhoArq), true); //true para retornar array associativo

        return $contatos;
    }

    public function adcionarContatos(Contato $c){

        
        if($c->getNome() == null || $c->getTelefone() == null){
            exit;
        }

        $contatos = $this->obterContatos();

        $contatos[] = [
            'nome' => $c->getNome(),
            'telefone' => $c->getTelefone()
        ];
        
        var_dump($contatos);
        
        $json = json_encode( $contatos ); 
        //$contatoStr = sprintf("%s, %s", $c->getNome(), $c->getTelefone());
        //echo $contatoStr;

        var_dump($json);

        file_put_contents($this->caminhoArq, $json);

    }

}