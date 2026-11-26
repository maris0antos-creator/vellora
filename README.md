# Vellora Perfumaria

Projeto de e-commerce de perfumes desenvolvido
para o curso técnico em Tecnologia da Informação
do Senac.

# Vellora Perfumaria

*Fragrâncias que marcam momentos.*

## Sobre o projeto

A Vellora é uma loja virtual de perfumes nacionais e internacionais, desenvolvida como projeto acadêmico do quarto bimestre do curso técnico em Tecnologia da Informação do Senac.

O sistema tem como objetivo simular uma experiência de compra online, permitindo que os clientes consultem produtos, realizem cadastros, adicionem perfumes ao carrinho e finalizem pedidos.

A identidade visual utiliza tons de vinho, rosé e creme, transmitindo elegância e sofisticação.

## Tecnologias utilizadas

- HTML5
- CSS3
- JavaScript
- Bootstrap 5.3.3
- PHP
- MySQL
- PDO
- XAMPP
- Git e GitHub

## Funcionalidades

### Área do cliente

- Vitrine com 16 perfumes.
- Pesquisa por nome do produto.
- Filtro por categorias.
- Visualização de detalhes e descrições.
- Cadastro e autenticação de usuários.
- Carrinho de compras utilizando sessões PHP.
- Alteração e remoção de produtos do carrinho.
- Validação das quantidades disponíveis em estoque.
- Finalização de pedidos.
- Simulação de pagamentos por PIX, boleto e cartão.

### Área administrativa

- Acesso restrito aos administradores.
- Cadastro de novos produtos.
- Listagem dos perfumes cadastrados.
- Edição de informações, preços e estoque.
- Exclusão de produtos sem vendas registradas.
- Visualização dos pedidos e seus respectivos itens.

## Banco de dados

O banco de dados MySQL possui cinco tabelas relacionadas:

- usuarios
- categorias
- produtos
- pedidos
- itens_pedido

A conexão é realizada por meio do PDO, utilizando consultas preparadas e variáveis de ambiente.

A finalização dos pedidos utiliza transações para garantir a consistência das informações e a atualização correta do estoque.

## Segurança

As senhas dos usuários são armazenadas utilizando password_hash e verificadas com password_verify.

O sistema utiliza sessões para controlar a autenticação e restringir o acesso à área administrativa.

O arquivo .env contém as configurações locais e não é disponibilizado no repositório.

## Instruções de instalação

1. Instale o XAMPP.
2. Baixe ou clone este repositório.
3. Coloque a pasta vellora dentro de C:\xampp\htdocs.
4. Inicie o Apache e o MySQL.
5. Acesse http://localhost/phpmyadmin.
6. Importe o arquivo database/schema.sql em uma instalação sem um banco vellora previamente criado.
7. Crie uma cópia do arquivo .env.example com o nome .env.
8. Configure os dados de conexão conforme o ambiente local.
9. Acesse http://localhost/vellora/.

## Configuração do administrador

Realize um cadastro normalmente pelo site utilizando o e-mail admin@vellora.com e uma senha de sua escolha.

No phpMyAdmin, selecione o banco vellora e execute:

```sql
UPDATE usuarios
SET tipo = 'admin'
WHERE email = 'admin@vellora.com';
```

Após realizar o login novamente, o usuário terá acesso ao painel administrativo.

Para cadastrar novos perfumes, coloque as imagens na pasta fotos e informe o nome correspondente no formulário administrativo.

## Processo de desenvolvimento

O projeto foi desenvolvido progressivamente, começando pela organização dos arquivos e modelagem do banco de dados.

Em seguida, foram implementadas a conexão PDO, a vitrine, as páginas de detalhes, a autenticação, o carrinho, o checkout e o painel administrativo.

As etapas foram registradas por meio de commits no Git, permitindo acompanhar a evolução do sistema.

## Observações

Este projeto possui finalidade exclusivamente educacional. Os preços e estoques são demonstrativos e os pagamentos são simulados, sem realizar cobranças reais.

As marcas e imagens dos perfumes pertencem aos seus respectivos titulares.

## Instituição

Senac Nações Unidas — Ensino Médio Técnico em Tecnologia da Informação.

2026.