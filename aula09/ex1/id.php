<?php

function obterId():int {
    
    $id = $_GET[ 'id' ] ?? null;

    if(! is_numeric( $id ) ){
        http_response_code(400); // Bad Content
        die(' Informe o id com um numero válido. ');
    }

    if( $id < 0 ){
        http_response_code(400); // Bad Content
        die(' O id deve ser um numero positivo. ');
    }

    return (int) $id;
}