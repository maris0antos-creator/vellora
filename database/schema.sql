CREATE DATABASE IF NOT EXISTS vellora
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE vellora;


CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('cliente', 'admin') DEFAULT 'cliente'
);


CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);


CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    estoque INT NOT NULL,
    imagem VARCHAR(255) NOT NULL,
    FOREIGN KEY (categoria_id)
        REFERENCES categorias(id)
);



CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    data_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    forma_pagamento ENUM('PIX', 'Boleto', 'Cartão') NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
);


CREATE TABLE itens_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id)
        REFERENCES pedidos(id),
    FOREIGN KEY (produto_id)
        REFERENCES produtos(id)
);



INSERT INTO categorias (nome) VALUES
('Nacional Feminino'),
('Nacional Masculino'),
('Internacional Feminino'),
('Internacional Masculino');



INSERT INTO produtos
(categoria_id, nome, descricao, preco, estoque, imagem)
VALUES

(1, 'Essencial Exclusivo - Natura',
'Fragrância feminina intensa e sofisticada, com notas florais e amadeiradas.',
239.90, 10, 'essencialexclusivo.jpg'),

(1, 'Glamour Secrets Black - O Boticário',
'Perfume feminino envolvente, com notas florais e adocicadas.',
169.90, 12, 'glamour.jpg'),

(1, 'La Victorie Intense - Eudora',
'Fragrância feminina marcante, elegante e intensa.',
199.90, 8, 'lavictorie.jpg'),

(1, 'Una Artisan - Natura',
'Perfume feminino sofisticado, com uma combinação de notas florais e amadeiradas.',
259.90, 10, 'una.jpg');


INSERT INTO produtos
(categoria_id, nome, descricao, preco, estoque, imagem)
VALUES

(2, 'The Blend Bourbon - O Boticário',
'Fragrância masculina quente e sofisticada, com notas especiadas.',
329.90, 8, 'blend.jpg'),

(2, 'Homem Tato - Natura',
'Perfume masculino envolvente, com características amadeiradas.',
189.90, 12, 'tato.jpg'),

(2, 'Club 6 Voyage - Eudora',
'Fragrância masculina marcante e versátil.',
149.90, 15, 'club6.jpg'),

(2, 'Uomini Black - O Boticário',
'Perfume masculino intenso, com notas amadeiradas e especiadas.',
159.90, 10, 'uomini.jpg');


INSERT INTO produtos
(categoria_id, nome, descricao, preco, estoque, imagem)
VALUES

(3, 'Sì - Giorgio Armani',
'Fragrância feminina elegante, com notas frutadas, florais e de baunilha.',
649.90, 8, 'si.jpg'),

(3, 'Donna Born in Roma - Valentino',
'Perfume feminino moderno, com notas de jasmim e baunilha.',
749.90, 6, 'valentino.jpg'),

(3, 'L''Interdit - Givenchy',
'Fragrância feminina sofisticada, com flores brancas e notas amadeiradas.',
629.90, 8, 'interdit.jpg'),

(3, 'Burberry Her - Burberry',
'Perfume feminino frutado, delicado e envolvente.',
599.90, 10, 'burberry.jpg');


INSERT INTO produtos
(categoria_id, nome, descricao, preco, estoque, imagem)
VALUES

(4, 'Le Male Le Parfum - Jean Paul Gaultier',
'Fragrância masculina intensa, com notas de cardamomo, lavanda e baunilha.',
649.90, 8, 'lemale.jpg'),

(4, 'Y Eau de Parfum - Yves Saint Laurent',
'Perfume masculino aromático, fresco e amadeirado.',
699.90, 6, 'ysl.jpg'),

(4, 'Dylan Blue - Versace',
'Fragrância masculina fresca, com notas aromáticas e amadeiradas.',
489.90, 10, 'dylan.jpg'),

(4, 'Explorer - Montblanc',
'Perfume masculino amadeirado, com notas frescas e sofisticadas.',
399.90, 12, 'explorer.jpg');