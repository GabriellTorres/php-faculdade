use aula06;

CREATE TABLE IF NOT EXISTIS produto(
	id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    codigo CHAR(6) NOT NULL UNIQUE,
    descricao VARCHAR(100) NOT NULL,
    estoque INT DEFAULT 0,
	preco DECIMAL(7,2) NOT NULL
) ENGINE = INNODB;

INSERT INTO produto(codigo, descricao, estoque, preco) 
VALUES
('111111', 'Biscoito Trakinas', 20, 4.00),
('222222', 'Perfume Hugo Boss Bottle Infinity', 5, 100.00),
('333333', 'Celular Sansung', 10, 1800.00),
('444444', 'Bicicleta Monark', 15, 100.00),
('555555', 'Maquita Makita', 20, 300.00);


===========================================================

use aula06;

CREATE TABLE IF NOT EXISTS departamento(
	id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
) ENGINE = INNODB;

ALTER TABLE produto ADD COLUMN departamento_id INT;

ALTER TABLE produto 
ADD CONSTRAINT fk_produto_departamento
FOREIGN KEY (departamento_id)
REFERENCES departamento(id)
ON DELETE SET NULL
ON UPDATE CASCADE;


===========================================================

use aula06;

INSERT INTO departamento (nome)
VALUES
	("Alimentação"),
    ("Bebidas"), 
    ("Perfumaria"),
    ("Eletrônicos"),
    ("Geral");


===========================================================


