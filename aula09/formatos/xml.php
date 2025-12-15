<?php

$xml = <<<'XML'
<?xml version="1.0" ?>
<produtos>
    <produto>
        <descricao> Mouse Acme </descricao>
        <preco> 100.00 </preco>
    </produto>

    <produto>
        <descricao> Teclado Xpto </descricao>
        <preco> 80.00 </preco>
    </produto>
</produtos>    
XML;

header('Content-Type: application/xml');
header('Content-Length: ' .strlen( $xml ));
echo $xml;