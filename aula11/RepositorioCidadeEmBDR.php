 <?php


require_once 'RepositorioCidade.php';
require_once 'RepositorioException.php';

class RepositorioCiadeEmBDR implements RepositorioCidade{

    public function __construct(
        private PDO $pdo
    ){}

    public function adicionar ( Cidade $c ): Cidade{
    
        try{
            $ps = $this->pdo->prepare('INSERT INTO cidade (nome) VALUES(?)');
            $ps->execute([$c->nome]);
            $id = (int) $this->pdo->lastInsertId();
            return new Cidade( $id, $c->nome);
        }catch( PDOException $e){
            throw new RepositorioException( 'Erro ao cadastrar a cidade.', 0, $e);
        }

    }

    public function cidadeExiste( string $nome ): bool{

        try{
            $ps = $this->pdo->prepare('SELECT id FROM cidade WHERE nome = ?');
            $ps->execute([$nome]);

            //return $ps->rowCount() > 0;
            return $ps->fetch !== false;
        }catch( PDOException $e){
            throw new RepositorioException( 'Erro ao consultar nome da cidade.', 0, $e);
        }

    }

    public function buscarTodos(): array{
        try{
            $ps = $this->pdo->query('SELECT * FROM cidade');
            $cidades = $ps->fetchAll(PDO::FETCH_ASSOC);
            return $cidades;
        }catch(PDOException $e){
            throw new RepositorioException( 'Erro ao buscar cidades', 0, $e);
        }
    }

    public function buscarCidade(int $id): Cidade{

        try{
            $ps = $this->pdo->prepare('SELECT * FROM cidade WHERE id = :id');
            $ps->execute([':id'=>$id]);

            $dados = $ps->fetch(PDO::FETCH_ASSOC);
            $cidade = new Cidade($dados['id'], $dados['nome']);
            return $cidade;
        }catch(PDOException $e){
            throw new RepositorioException( 'Erro ao buscar cidade', 0, $e);
        }
    } 


}