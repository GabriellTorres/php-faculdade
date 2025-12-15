<?php //php -S localhost:8080

    $metodoHttp = $_SERVER['REQUEST_METHOD'];
    $url = trim($_SERVER['REQUEST_URI'], "/");

    $partesUrl = explode( '/', $url ); 
    
    //echo $metodoHttp, ' ', $url; 

    if($metodoHttp === 'GET' && $url === 'setores') {
        http_response_code( 200 );
        header( 'Content-Type: application/json' ); // sempre antes do corpo

        $setores = [
            [ 'id'=> 1, 'nome'=>'Geral' ],
            [ 'id'=> 2, 'nome'=>'Informatica' ],
            [ 'id'=> 3, 'nome'=>'Alimentos' ],
        
        ];

        echo json_encode($setores);
    }else if( $metodoHttp === 'POST' && $url === 'setores' ){

        $conteudo = file_get_contents( 'php://input' ); // Retornar o que foi enviada no corpo da requisição

        $setor =  json_decode( $conteudo, true ); // JSON para array

        http_response_code(201); // Created
        echo 'TO-DO: cadastrar ', $setor['nome'] ?? '';
    }

    else if( $metodoHttp === 'PUT' && $partesUrl[0] === 'setores' && is_numeric( $partesUrl[ 1 ] ?? '')){

        $id = $partesUrl[ 1 ]; //id a alterar

        $conteudo = file_get_contents( 'php://input' ); // Retornar o que foi enviada no corpo da requisição

        $setor =  json_decode( $conteudo, true ); // JSON para array

        echo 'TO-DO: cadastrar ', $setor['nome'] ?? '', ' com id: ', $id;
    }

    else if( $metodoHttp === 'DELETE' && $partesUrl[0] === 'setores' && is_numeric( $partesUrl[ 1 ] ?? '')){

        $id = $partesUrl[ 1 ]; //id a alterar

        // http_response_code( 204 ); // No content
        echo 'TO-DO: remover com id: ', $id;
    }

    
    
    else if( $url === 'setores'){
        http_response_code( 405 ); // Method Not Allowed ( Método não permitido )
        echo "Método indisponível :(";

    }
    
    else{
        http_response_code(404);
        echo 'Não encontrei :(';
    }

?>