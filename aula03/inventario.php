<?php



$conteudo = file_get_contents('Produtos.csv');
//var_dump( $conteudo );

$linhas = explode( "\n", $conteudo );
array_pop( $linhas );  // Remove a ultima linha que esta vazia
array_shift($linhas); // Remove a linha do título
//var_dump($linhas);

$produtos = []; //Matriz
foreach( $linhas as $linha){
    //Exemplo: "Cerveja Heineken 600ml; 50; R$ 6,00"
    [ $descricao, $estoque, $preco ] = explode(';', $linha); 

    $estoque = (int) $estoque;
    $preco = str_replace([' ', 'R$', '.'], '', $preco);
    $preco = trim($preco, '"');
    $preco = (float) str_replace(',', '.', $preco);
    var_dump($preco);

    $produtos[] = [ 'descricao' => $descricao,
                    'estoque' => $estoque,
                    'preco' => $preco 
                ];
}

// EXERCÍCIO: crie uma função calcularInventário(), que receba 
// o array de produtos e retorne o invetário dos mesmo -
// ou seja, a soma das multiplicações dos estoques pelos preços.
// Em seguida, imprima o inventário dos produtos.

function calcularInventario($produtos){
    $inventarios = [];
    $total = 0;
    foreach($produtos as $produto){

        $calculo = (float) $produto['estoque'] * $produto['preco'];
        $inventario = [
                        'descricao' => $produto['descricao'], 
                        'inventario' => $calculo
                    ];
        array_push($inventarios, $inventario);
        $total = (float) $total + $calculo;
    }

    listarInventario($inventarios, $total);
}

function listarInventario($inventarios, $totalInventario){

    foreach($inventarios as $indice => $inventario){
        echo $indice,')', $inventario['descricao'], ': ', $inventario['inventario'], PHP_EOL; 
    }

    echo "Total: ", number_format($totalInventario, 2, ',', '.'), PHP_EOL;
}

calcularInventario($produtos);

