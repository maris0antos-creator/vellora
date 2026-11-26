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


USE vellora;

UPDATE produtos SET descricao =
'Deo Parfum feminino de perfil floral cítrico. Combina o frescor da mandarina e do cassis com um buquê de rosas, frésias e magnólias. Seu fundo de sândalo e almíscar proporciona um aroma elegante e envolvente.'
WHERE id = 1;

UPDATE produtos SET descricao =
'Fragrância feminina oriental frutal, que combina a doçura da framboesa e da ameixa com a delicadeza da flor de tiaré. A base de baunilha, âmbar e sândalo proporciona um aroma marcante e sofisticado.'
WHERE id = 2;

UPDATE produtos SET descricao =
'Eau de Parfum feminino oriental amadeirado. Apresenta uma abertura de pimenta rosa e mandarina, seguida pela intensidade da tuberosa e da flor de laranjeira. Seu fundo de baunilha e patchouli oferece um toque cremoso e elegante.'
WHERE id = 3;

UPDATE produtos SET descricao =
'Deo Parfum feminino chipre floral. Combina notas frescas de cassis, bergamota e mandarina com um coração de peônia, jasmim e rosa. O fundo de patchouli, sândalo e baunilha complementa sua personalidade sofisticada.'
WHERE id = 4;

UPDATE produtos SET descricao =
'Eau de Parfum masculino oriental especiado. Reúne notas de cravo, canela, pimenta preta e noz-moscada, equilibradas pelo frescor da lavanda e pela doçura da baunilha bourbon. Uma fragrância intensa e aconchegante.'
WHERE id = 5;

UPDATE produtos SET descricao =
'Deo Parfum masculino amadeirado especiado. A combinação de pimenta preta e cardamomo se une às notas de íris e sândalo. Seu fundo de cumaru, âmbar e couro proporciona uma fragrância quente e marcante.'
WHERE id = 6;

UPDATE produtos SET descricao =
'Fragrância masculina de perfil quente e envolvente, inspirada nos aromas do Caribe. Sua composição apresenta acordes de carvalho, cacau e café, que conferem profundidade e personalidade ao perfume.'
WHERE id = 7;

UPDATE produtos SET descricao =
'Fragrância masculina oriental especiada. Abre com pimenta preta e cardamomo, evoluindo para notas de canela, gerânio e patchouli. O fundo de âmbar, fava-tonka e baunilha cria um aroma quente e intenso.'
WHERE id = 8;

UPDATE produtos SET descricao =
'Eau de Parfum feminino que combina o caráter frutado do cassis com a delicadeza da rosa e da frésia. A presença da baunilha e do almíscar branco complementa sua assinatura elegante e envolvente.'
WHERE id = 9;

UPDATE produtos SET descricao =
'Eau de Parfum feminino floriental inspirado na cidade de Roma. Combina a riqueza do jasmim sambac com as nuances amadeiradas do cashmeran e a intensidade da baunilha bourbon. Uma fragrância moderna e sofisticada.'
WHERE id = 10;

UPDATE produtos SET descricao =
'Eau de Parfum feminino floral amadeirado. Apresenta notas de bergamota e gengibre, seguidas por um buquê de flor de laranjeira, jasmim e tuberosa. O fundo de patchouli e vetiver cria um contraste intenso e elegante.'
WHERE id = 11;

UPDATE produtos SET descricao =
'Eau de Parfum feminino gourmand frutado, inspirado na energia de Londres. Combina frutas vermelhas e escuras com notas de violeta e jasmim, complementadas por um fundo de madeiras e âmbar cremoso.'
WHERE id = 12;

UPDATE produtos SET descricao =
'Eau de Parfum Intense masculino da família âmbar amadeirada. A abertura especiada de cardamomo encontra um coração de lavanda e íris, finalizando com uma base de baunilha quente e envolvente.'
WHERE id = 13;

UPDATE produtos SET descricao =
'Eau de Parfum masculino de perfil fougère aromático. Combina o frescor da sálvia e do gerânio com acordes amadeirados e a intensidade da fava-tonka. Uma fragrância que equilibra frescor e profundidade.'
WHERE id = 14;

UPDATE produtos SET descricao =
'Eau de Toilette masculino aromático, com inspiração mediterrânea. Reúne notas aquáticas, bergamota e toranja, acompanhadas por ambroxan e pimenta preta. Seu fundo contém almíscar, açafrão, incenso e fava-tonka.'
WHERE id = 15;

UPDATE produtos SET descricao =
'Eau de Parfum masculino amadeirado, inspirado no espírito de aventura. Apresenta notas de bergamota e sálvia, um coração de vetiver, couro e sândalo, e uma base de patchouli e akigalawood.'
WHERE id = 16;
