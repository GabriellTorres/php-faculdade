<?php
require_once('repository/ConexaoPDO.php');
require_once('repository/LivroRepositoryEmBDR.php');
require_once('model/Livro.php');

$metodo = $_SERVER['REQUEST_METHOD'];
$url = trim($_SERVER['REQUEST_URI'], "/");

$partes = explode('/', $url);

$pdo = null;

try{
    $pdo = criarPDO();
} catch (PDOException $e){
    http_response_code(500);
    die("Erro ao conecar ao banco de dados: " . $e->getMessage());
}

$livroRepository = new LivroRepositoryEmBDR($pdo);

if($metodo === 'GET' && $url === 'livros' ){

    try{
        $livros = $livroRepository->obterTodos();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($livros);
        exit;
    }catch (Exception $e){
        http_response_code(500);
        die("Erro ao obter livros: " . $e->getMessage());
    }
}else if($metodo === 'GET' && ($partes[0] ?? '' && is_numeric($partes[1] ?? ''))){

    try{

        $livros = $livroRepository->obterUm( (int) $partes[1] );
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($livros);

    }catch (Exception $e){
        http_response_code(500);
        die("Erro ao obter livro: " . $e->getMessage());
    }
}else if($metodo === 'POST' && $url === 'livros'){
    try{
        $dados = json_decode(file_get_contents(('php://input')));

        $livro = new Livro(
            $dados->titulo,
            $dados->autor,
            $dados->editora
        );

        $livroCriado = $livroRepository->criar($livro);
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode($livroCriado);
    }catch (Exception $e){
        http_response_code(500);
        die("Erro ao criar livro: " . $e->getMessage());
    }
}else if($metodo === 'PUT' && ($partes[0] ?? '' && is_numeric($partes[1] ?? ''))){

    try{
        $dados = json_decode(file_get_contents(('php://input')));

        $livro = new Livro(
            (int) $partes[1],
            $dados->titulo,
            $dados->autor,
            $dados->editora
        );

        $livroAtualizado = $livroRepository->atualizar($livro);
        $message = "Livro atualizado com sucesso.";
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($message);

    }catch (Exception $e){
        http_response_code(500);
        die("Erro ao atualizar livro: " . $e->getMessage());
    }
}else if($metodo === 'DELETE' && ($partes[0] ?? '' && is_numeric($partes[1] ?? ''))){

    try{

        $livro = $livroRepository->obterUm( (int) $partes[1] );

        $livroRepository->deletar($livro);
        $message = "Livro deletado com sucesso.";
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($message);

    }catch (Exception $e){
        http_response_code(500);
        die("Erro ao deletar livro: " . $e->getMessage());
    }
}else{
    http_response_code(404);
    die("Rota não encontrada.");
}