<?php

require_once "Produto.php";

$p = new Produto(1, "Mouse Acme");
echo $p->getId(), ' ', $p->getDescricao(), PHP_EOL;
echo $p, PHP_EOL;

echo json_encode( $p ), PHP_EOL;