-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS hamburgueria;
USE hamburgueria;

-- Tabela de categorias
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL
);

-- Tabela de produtos
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(6,2) NOT NULL,
    imagem VARCHAR(255),
    categoria_id INT NOT NULL,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- Inserir categorias
INSERT INTO categorias (nome) VALUES 
('Lanches'),
('Acompanhamentos'),
('Bebidas'),
('Sobremesas');

-- Inserir produtos
INSERT INTO produtos (nome, descricao, preco, imagem, categoria_id) VALUES
('Big Burger', 'Hambúrguer duplo com queijo cheddar e bacon crocante', 24.90, 'big_burger_new.jpg', 1),
('Chicken Crispy', 'Frango crocante com maionese especial e alface', 21.90, 'chicken_crispy_new.jpg', 1),
('Mega Cheese', 'Hambúrguer triplo com queijo cheddar derretido', 26.90, 'mega_cheese_new.jpg', 1),
('Batata Frita', 'Porção média de batata frita dourada e crocante', 9.90, 'batata_frita_new.jpg', 2),
('Batata Cheddar', 'Batata frita com cheddar e bacon', 14.90, 'batata_cheddar_new.jpg', 2),
('Onion Rings', 'Anéis de cebola empanados e fritos', 8.90, 'onion_rings_new.jpg', 2),
('Coca-Cola 500ml', 'Refrigerante gelado sabor original', 6.50, 'coca_cola_new.jpg', 3),
('Guaraná 500ml', 'Refrigerante gelado sabor guaraná', 6.50, 'guarana_new.jpg', 3),
('Suco de Laranja', 'Suco natural de laranja gelado', 7.90, 'suco_laranja_new.jpg', 3),
('Sundae Chocolate', 'Sobremesa gelada com calda de chocolate', 7.00, 'sundae_chocolate_new.jpg', 4),
('McFlurry', 'Sorvete cremoso com cobertura de chocolate', 8.50, 'mcflurry_new.jpg', 4),
('Torta de Maçã', 'Torta quentinha de maçã com canela', 6.50, 'torta_maca_new.jpg', 4);
