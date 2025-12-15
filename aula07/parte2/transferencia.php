<?php

require_once 'conexao.php';
require_once 'Conta.php';

$pdo = null;

try{
    $pdo = criarPDO();
}catch(PDOExcption $e){
    echo $e->getMessage();
}

//Listar contas
$ps = $pdo->prepare('SELECT * FROM conta');
var_dump($ps);

$ps->execute();

while( ($conta = $ps->fetch()) != false){
    echo "\n{$conta['cpf']} - R$ {$conta['saldo']}", PHP_EOL; 
}

//Coletar dados

$cpfOrigem = readline("Cpf origem: ");
$cpfDestino = readline("Cpf destino: ");
$valor = readline("Valor de tranferencia: ");

if( ! is_numeric($valor)){
    die( 'O valor deve ser numérico!');
}


transferir($pdo, $cpfOrigem, $cpfDestino, $valor);


function transferir($pdo, $cpfOrigem, $cpfDestino, $valor){
    try{

        
        $ps2 = $pdo->prepare(
            'SELECT * FROM conta WHERE cpf = :cpfOrigem'
        );
        $ps2->execute(['cpfOrigem' => $cpfOrigem]);
        $contaO = $ps2->fetch();

        $ps2 = $pdo->prepare(
            'SELECT * FROM conta WHERE cpf = :cpfDestino'
        );
        $ps2->execute(['cpfDestino' => $cpfDestino]);
        $contaD = $ps2->fetch();


        if($contaO['cpf'] != $cpfOrigem || $contaD['cpf'] != $cpfDestino){
            die("Cpf fornecido não existe");
        }


        $pdo->beginTransaction();

        $ps2 = $pdo->prepare(
            'UPDATE conta SET saldo = saldo - :valorAdc WHERE cpf = :cpfOrigem AND saldo >= :valor'
        );

        $ps2->execute([
            'valorAdc' => $valor,
            'cpfOrigem' => $cpfOrigem,
            'valor' => $valor
        ]);

        if( $ps -> rowCount() < 1){
            throw new Excption ("Conta de origem sem saldo suficiente!");
        }

        $ps2 = $pdo->prepare( 
            'UPDATE conta SET saldo = saldo + :valorAdc WHERE cpf = :cpfDestino'
        );

        $ps2->execute([
            'valorAdc' => $valor,
            'cpfDestino' => $cpfDestino
        ]);


        $pdo->commit();
    }catch(Exception $e){

        if($pdo->inTrasaction()){
            $pdo->rollback();
        }
        echo $e->getMessage();
    }
}