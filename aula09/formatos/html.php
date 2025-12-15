<?php

    $texto = 'Exemplo😊';

    header(' Content-type: text/html; charset=UTF-8' );
    header( 'Content-lenght: ' . strlen($texto));
    echo 'Exemplo';

    //mb-strlen - caracteres
    //strlen - bytes
?>