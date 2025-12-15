<?php

function criarPDO(){
    return new PDO('mysql:dbname=aula06;host=localhost;charset=utf8',
                    'root', '', [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}