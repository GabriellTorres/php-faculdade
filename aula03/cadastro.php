<?php

// EXERCÍCIO 2: em um arquivo cadastro.php, solicite que o
// usuário informe os dados de um produto. Caso algum dado
// esteja inválido, uma mensagem deve ser exibida e o produto
// não deve ser cadastrado. A descrição deve ter de 2 a 100
// caracteres. O estoque deve ser um valor inteiro não negativo.
// O preço deve ser um número e estar entre um centavo e 99.999,99.
// Caso o produto seja válido, este deve ser cadastrado no
// arquivo produtos.csv, mantendo a mesma formatação deste.
// Utiliza sprintf()



const ARQUIVO_PRODUTOS = 'Produtos.csv';

$produtos = [];

echo "Cadastre um produto:\n 
        (Descricao)       \n
        (Estoque)         \n
        (Preco)           \n";

$descricao = readline("Descricao: ");
$estoque = (int) readline("Estoque: ");
$preco = (float) readline("Preco: ");

if (mb_strlen($descricao) < 2 || mb_strlen($descricao) > 100) {
    sprintf('Descrição deve ter no mínimo 2 caracteres e no máximo 100');
    exit;
}

if ($estoque < 0) {
    sprintf('Estoque deve ser um valor positivo!');
    exit;
}

if (!is_numeric($preco) || $preco < 0.01 || $preco > 99999.99) {
    sprintf('Preco deve ser um valor entre 0.01 e 99.999,99');
    exit;
}

cadastrarProduto($descricao, $estoque, $preco);

function cadastrarProduto($descricao, $estoque, $preco)
{
    $preco = number_format($preco, 2, ',', '.');

    $produto = ['descricao' => $descricao, 'estoque' => $estoque, 'preco' => $preco];

    salvarParaArquivo(implode(';', $produto));
}




function salvarParaArquivo($produto)
{
    file_put_contents(ARQUIVO_PRODUTOS, $produto . PHP_EOL, FILE_APPEND);
}

function carregarDeArquivos(&$produtos)
{

    if (! file_exists(ARQUIVO_PRODUTOS)) {
        return;
    }
    $produtos = file_get_contents(ARQUIVO_PRODUTOS);
}
