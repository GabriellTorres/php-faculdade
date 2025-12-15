<?php

require_once'Contato.php';

interface RepositorioContatos{

    public function obterContatos();

    public function adcionarContatos( Contato $c );
}