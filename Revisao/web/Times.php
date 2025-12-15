<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Times</title>
</head>
<body>
    <h1>Times</h1>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
            </tr>
        </thead>

        <tbody>
            <?php
                require_once 'RepositorioTimeFutebolEmBDR.php';
                require_once 'Conexao.php';
                
                $times = [];

                try{
                    $repo = new RepositorioTimeFutebolEmBDR(criarPDO());
                    $times = $repo->Todos();
                }catch(Exception $e){
                    die('Erro consultando times.');
                }

                foreach( $times as $t ){
                    echo "<tr> <td>{$t['id']}</td> <td>{$t['nome']}</td> </tr>";
                }
            ?>
        </tbody>
    </table>

</body>
</html>