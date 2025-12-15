use aula06;

CREATE TABLE conta (
	id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    cpf CHAR(11) NOT NULL UNIQUE,
    dono VARCHAR(100) NOT NULL, -- nome
    saldo DECIMAL(10,2) DEFAULT 0
)ENGINE = INNODB;  -- O innodb suporta transação;

INSERT INTO conta (cpf, dono, saldo) VALUES
('11111111111', 'Maria da Silva', 2000.00),
('22222222222', 'João de Souza', 1000.00),
('33333333333', 'José Costa', 500.00);