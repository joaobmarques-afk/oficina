
CREATE DATABASE IF NOT EXISTS oficina_db DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE oficina_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    perfil VARCHAR(20) DEFAULT 'atendente'
);

CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    telefone VARCHAR(20),
    email VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS veiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    modelo VARCHAR(50) NOT NULL,
    marca VARCHAR(30) NOT NULL,
    ano INT,
    placa VARCHAR(10) NOT NULL UNIQUE,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS mecanicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    especialidade VARCHAR(50),
    telefone VARCHAR(20)
);

CREATE TABLE IF NOT EXISTS pecas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    estoque INT NOT NULL
);

CREATE TABLE IF NOT EXISTS ordens_servico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    veiculo_id INT NOT NULL,
    mecanico_id INT NOT NULL,
    peca_id INT,
    quantidade_pecas INT DEFAULT 0,
    descricao_defeito TEXT NOT NULL,
    valor_servico DECIMAL(10,2) NOT NULL,
    valor_total DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) DEFAULT 'Em Aberto',
    data_entrada DATE NOT NULL,
    FOREIGN KEY (veiculo_id) REFERENCES veiculos(id),
    FOREIGN KEY (mecanico_id) REFERENCES mecanicos(id),
    FOREIGN KEY (peca_id) REFERENCES pecas(id)
);

INSERT INTO usuarios (nome, email, senha, perfil) VALUES 
('Administrador', 'admin@oficina.com', '123456', 'admin');

INSERT INTO clientes (nome, cpf, telefone, email) VALUES 
('Silva Sauro', '111.222.333-44', '(11) 98888-7777', 'silva@email.com'),
('Maria Souza', '222.333.444-55', '(11) 97777-6666', 'maria@email.com');

INSERT INTO veiculos (cliente_id, modelo, marca, ano, placa) VALUES 
(1, 'Gol G6', 'Volkswagen', 2015, 'ABC-1234'),
(2, 'Civic', 'Honda', 2020, 'XYZ-9876');

INSERT INTO mecanicos (nome, especialidade, telefone) VALUES 
('Mestre Japa', 'Injeção Eletrônica', '(11) 96666-5555'),
('Chicão da Graxa', 'Suspensão e Freios', '(11) 95555-4444');

INSERT INTO pecas (nome, preco_unitario, estoque) VALUES 
('Pastilha de Freio', 120.00, 30),
('Filtro de Óleo', 45.00, 50),
('Amortecedor Dianteiro', 350.00, 12);

INSERT INTO ordens_servico (veiculo_id, mecanico_id, peca_id, quantidade_pecas, descricao_defeito, valor_servico, valor_total, status, data_entrada) VALUES 
(1, 2, 1, 2, 'Troca de pastilhas de freio batendo', 150.00, 390.00, 'Finalizado', '2026-06-01'),
(2, 1, 2, 1, 'Revisão de injeção e troca de óleo', 200.00, 245.00, 'Em Aberto', '2026-06-05');