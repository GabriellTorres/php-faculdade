<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Produtos</title>
</head>
<body class="bg-dark">
    <h1 class="text-light fw-semibold">Listagem de Produtos</h1>

    <a href="cadastro.html" class="text-light" >Cadastrar</a>

    <form action="">
        <label for="pesquisa" class="text-light fw-semibold">Pesquisa: </label>
        <input type="search" name="pesquisa" id="pesquisa" placeholder="pesquisar"
         value="<?php echo $_GET['pesquisa']?? '';?>">
        <button class="btn btn-primary">Pesquisar</button>
        <input type="reset" value="Limpar">
    </form>

    <table class="table table-dark">
        <thead>
            <th>Id</th>
            <th>Descrição</th>
            <th>Preço</th>
        </thead>

        <tbody>

        <?php 
            require_once 'produtos.php';
            gerarLinhasProdutos();
        ?>


        </tbody>

    </table>

    <button class="btn btn-primary">Saiba mais</button>
</body>
</html>