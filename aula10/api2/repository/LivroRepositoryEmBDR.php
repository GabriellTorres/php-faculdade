<?php

require_once('repository/ConexaoPDO.php');
require_once('repository/LivroRepository.php');

class LivroRepositoryEmBDR implements LivroRepository{

    private $pdo;

    function __construct($pdo = null){
        $this->pdo = $pdo;
    }

    public function obterTodos() :array{

        $sql = <<<SQL
            SELECT * FROM livro;
        SQL;

        $livros = $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $livros;
        
    }

    public function obterUm($id) {

        if(! is_numeric($id)){
            throw new RuntimeException("Forneça um ID numérico (inteiro) maior ou igual a 0.");
        }

        $sql = <<<SQL
            SELECT * FROM livro WHERE id = :id;
        SQL;

        $ps = $this->pdo->prepare($sql);
        $ps->execute([':id' => $id]);
        $resultado = $ps->fetch(PDO::FETCH_ASSOC);

        if(!$resultado){
            throw new RuntimeException("Livro não encontrado para o ID $id.");
        }

        $livro = new Livro(
            $resultado['id'],
            $resultado['titulo'],
            $resultado['autor'],
            $resultado['editora']
        );

        return $livro;
    }

    public function criar(Livro $livro){

        $sql = <<<SQL
            INSERT INTO livro (titulo, autor, editora)
            VALUES (:titulo, :autor, :editora);
        SQL;

        $ps = $this->pdo->prepare($sql);
        $ps->execute(
            [
                ':titulo' => $livro->getTitulo(),
                ':autor' => $livro->getAutor(),
                ':ano_publicacao' => $livro->getEditora()
            ]
        );

        $id = $this->pdo->lastInsertId();
        $livro->setId($id);
    }

    public function atualizar(Livro $livro){

        $sql = <<<SQL
            UPDATE livro
            set titulo = :titulo, 
                autor = :autor, 
                editora = :editora
            WHERE id = :id;
        SQL;

        $ps = $this->pdo->prepare($sql);
        $ps->execute(
            [
                ':titulo' => $livro->getTitulo(),
                ':autor' => $livro->getAutor(),
                ':editora' => $livro->getEditora(),
                ':id' => $livro->getId()
            ]
        );

        if($ps->rowCount() === 0){
            throw new RuntimeException("Livro não encontrado para o ID " . $livro->getId() . ".");
        }
        
    }

    public function deletar($id){

        if(! is_numeric($id)){
            throw new RuntimeException("Forneça um ID numérico (inteiro) maior ou igual a 0.");
        }

        $sql = <<<SQL
            DELETE FROM livro WHERE id = :id;
        SQL;

        $ps = $this->pdo->prepare($sql);
        $ps->execute([':id' => $id]);

        if($ps->rowCount() === 0){
            throw new RuntimeException("Livro não encontrado para o ID $id.");
        }
    }

}