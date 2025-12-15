<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alteraçãp</title>
</head>
<body>

<?php 

    require_once('id.php');
    require_once('conexao.php');

    $id = obterId();

    $achou = false;
    try{
        $pdo = criarPDO();
        $ps = $pdo->prepare('SELECT id, descricao,preco FROM produto WHERE id=:id');
        $ps->execute([':id'=> $id]);

        //$achou = $ps->rowCount() > 0;
        $p = $ps->fetch(PDO::FETCH_ASSOC); // só os nomes
        $achou = $p !== false;
    }catch( PDOException $e){
        http_response_code(500);
        die('Erro ao consultar o produto.' );
    }

    if(! $achou){
        $html = <<< HTML
            Id $id não encotrado.
            <a href="index.php"> Voltar </a>
        HTML;

        die( $html );
    }
    
?>

    <h1>Cadastro de Produto</h1>
    <form method="POST" action="alterar.php">

        <input type="hidden" name="id" value="<?php echo $p['id'] ?? ''; ?>">  

        

        <label for="descricao"></label>
        <input type="text" name="descricao" id="descricao" minlength="2" maxlength="60" 
               value="<?php echo $p['descricao'] ?? ''; ?>" required>

        <label for="preco"></label>
        <input type="number" name="preco" id="preco" min="1" max="999999" 
               value="<?php echo $p['preco'] ?? ''; ?>" required>

        <button >Salvar</button>
    </form>
</body>
</html>