<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos</title>
</head>
<body>
    <h1>Listagem de Produtos</h1>

    <a href="cadastro.html" >Cadastrar</a>

    <form action="">
        <label for="pesquisa" class="text-light fw-semibold">Pesquisa: </label>
        <input type="search" name="pesquisa" id="pesquisa" placeholder="pesquisar"
         value="<?php echo $_GET['pesquisa']?? '';?>">
        <button>Pesquisar</button>
        <input type="reset" value="Limpar">
    </form>

    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Descrição</th>
                <th>Preço</th>
                <th>Remoção</th>
                <th>Alterar</th>
            </tr>
        </thead>

        <tbody>

        <?php 
            require_once 'produtos.php';
            gerarLinhasProdutos();
        ?>


        </tbody>

    </table>

</body>
</html>