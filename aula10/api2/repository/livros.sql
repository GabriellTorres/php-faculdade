CREATE TABLE livro (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE,
    autor VARCHAR(100),
    editora VARCHAR(100)
)ENGINE=INNODB;

INSERT INTO livro (nome, autor, editora) VALUES
('Maus', 'Art Spiegelman', 'Principia' ),
('Noites Brancas', 'Dostoyevsky', 'Editora34' ),
('Diário de um Banana', 'Jeff Kinney', 'VR Editora'),
('Turma da Mônica', 'Mauricio de Sousa', 'Panini'),