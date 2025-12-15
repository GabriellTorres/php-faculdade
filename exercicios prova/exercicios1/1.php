<?php
 
//$tel = readline("Número de telefone: ");

function telFormat($tel){
    $lengthTel = strlen($tel);

    if($lengthTel != 8 && $lengthTel != 10 && $lengthTel != 11){
        die("Telefone informado incorretamente!");
    }
    if( ! is_numeric($tel)){
        return $tel;
    }

    if($lengthTel == 8){
        $parte1 = substr($tel,0,4);
        $parte2 = substr($tel,4,4);
        return sprintf("%d %d", $parte1, $parte2);
    }

    else if($lengthTel == 10){
        $parte1 = substr($tel,0,2);
        $parte2 = substr($tel,2,4);
        $parte3 = substr($tel,6,4);
        return sprintf("(%d) %d-%d", $parte1, $parte2, $parte3);
    }
    else if($lengthTel == 11){
        if(substr($tel,0,4) == "0800" || substr($tel,0,4) == "0300"){
            $parte1 = substr($tel,0,4);
            $parte2 = substr($tel,4,3);
            $parte3 = substr($tel,7,4);
            return sprintf("0%d %d %d", $parte1, $parte2, $parte3);
        }

        $parte1 = substr($tel,0,2);
        $parte2 = substr($tel,2,1);
        $parte3 = substr($tel,3,4);
        $parte4 = substr($tel,7,4);

        return sprintf("(%d) %d-%d-%d", $parte1, $parte2, $parte3, $parte4);

    }


}

//$respose = telFormat($tel);
//var_dump($respose);