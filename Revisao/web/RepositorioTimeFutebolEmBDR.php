<?php


require_once 'RepositorioException.php';

class RepositorioTimeFutebolEmBDR{

    public function __construct(private PDO $pdo){
        $this->pdo = $pdo;
    }
    
    public function adicionar( string $time ):void{

        try{
            $ps = $this->pdo->prepare('INSERT INTO time(nome) VALUES (?)');
            $ps->execute([$time]);
        }catch( PDOException $e ){
            throw new RepositorioException( 'Erro ao salvar o time' ,(int) $e->getCode(), $e); //rastro da pilha
        }
    }

    public function adicionarTodos(string ...$times):int {

        try{
            $this->pdo->beginTransaction();

            $ps = $this->pdo->prepare('INSERT INTO time(nome) VALUES (?)');


            foreach($times as $time){
                $ps->execute([$time]);
            }

            $this->pdo->commit();
            return $ps->rowCount();

        }catch( PDOException $e ){

            $this->pdo->rollBack();
            throw new RepositorioException( 'Erro ao salvar o time' ,(int) $e->getCode(), $e); //rastro da pilha
        }
    }

    public function todos(){
        return $this->pdo->query('SELECT id, nome FROM time')->fetchALL(PDO::FETCH_ASSOC);
    }
}

/*$arquivo = __DIR__ . '/banco3.sqlite'; //SQLite funciona sem um SGDB 

$arquivoExiste = file_exists($arquivo);
$pdo = new PDO( "sqlite:{$arquivo}" ); // Cria o arquivo ao conectar

$repo = new RepositorioTimeFutebolEmBDR($pdo);

if(! $arquivoExiste ){ // Primeira vez, cria a estrutura
    $sql = <<<'SQL'
        CREATE TABLE time (
            id INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
            nome TEXT NOT NULL UNIQUE
        );
    SQL;

    $pdo->exec($sql);
}


do{
    $time = trim( readline(' Time (vazio p/ sair): '));
    if(empty($time)){
        break;
    }

    try{
        $repo->adicionar($time);
    }catch(RepositorioException $e){
        echo $e->getMessage(), PHP_EOL;
    }
} while ($time != '');*/