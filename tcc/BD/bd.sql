 CREATE DATABASE realeza;
use realeza;

-- 1. Criação da tabela USUARIOS
CREATE TABLE usuarios (
    id_usu INT AUTO_INCREMENT PRIMARY KEY,
    nomecompl VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    usuario VARCHAR(255) NOT NULL,
    senha VARCHAR(255) NOT null
);


CREATE TABLE barbeiros (
    id_bar INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    telefone VARCHAR(15) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);


CREATE TABLE barbearias (
    id_brs INT AUTO_INCREMENT PRIMARY KEY,
    id_bar INT NOT NULL,
    nome_social VARCHAR(150) NOT NULL,
    razao_social VARCHAR(150) NOT NULL,
    cnpj VARCHAR(18) NOT NULL UNIQUE,
    cep VARCHAR(9) NOT NULL,
    endereco VARCHAR(255) NOT NULL,
    cidade VARCHAR(100) NOT NULL,
    estado VARCHAR(50) NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (id_bar) REFERENCES barbeiros(id_bar)
);






-- tabela de serviços
CREATE TABLE IF NOT EXISTS servicos (
    id_serv INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS servicos_barbearias (
    id_serv INT NOT NULL,
    id_brs INT NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_brs) REFERENCES barbearias(id_brs),
    FOREIGN KEY (id_serv) REFERENCES servicos(id_serv)
);
    
--tabela de barbeiros_servicos 
CREATE TABLE barbeiros_servicos(
    id_bar INT NOT NULL,
    id_serv INT NOT NULL,
    -- PRIMARY KEY (id_bar, id_serv), explicar linha
    FOREIGN KEY (id_bar) REFERENCES barbeiros(id_bar),
    FOREIGN KEY (id_serv) REFERENCES servico(id_serv)

);

CREATE TABLE produtos (
    id_pdt INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT NULL,
    preco DECIMAL(10,2) NOT NULL,
    situacao TINYINT(1) DEFAULT 1,
    imagem VARCHAR(255) NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE produtos_barbearias (
    id_pdt INT NOT NULL,
    id_brs INT NOT NULL,
    FOREIGN KEY (id_pdt) REFERENCES produtos(id_pdt)
    FOREIGN KEY (id_brs) REFERENCES barbearias(id_brs)
);



CREATE TABLE agendamentos (
    id_agendamento INT AUTO_INCREMENT PRIMARY KEY,
    
    id_brs INT NOT NULL, 
    id_serv INT NULL, 
    data_hora DATETIME NOT NULL,
    servico VARCHAR(255) NULL, 
    status ENUM('pendente', 'confirmado', 'cancelado', 'concluido') NOT NULL DEFAULT 'pendente',
    nome_cliente VARCHAR(100) NOT NULL,
    telefone_cliente VARCHAR(20) NOT NULL,
    
    id_usu INT NULL, 
    FOREIGN KEY (id_brs) REFERENCES barbearias(id_brs),
    FOREIGN KEY (id_serv) REFERENCES servicos(id_serv),
    FOREIGN KEY (id_usu) REFERENCES usuarios(id_usu),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

