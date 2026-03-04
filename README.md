Sistema de Cadastro de Animais

Projeto CRUD desenvolvido em PHP utilizando MySQL, com execução em ambiente local via XAMPP.

🛠 Tecnologias Utilizadas

PHP: 8.2.12 (executado via XAMPP)

MySQL: 10.4.32-MariaDB

Servidor Web: Apache (XAMPP)

Gerenciador de Banco: MySQLYog

Frontend: Bootstrap 5

Extensão de Banco: MySQLi

⚙️ Configuração do Ambiente

O projeto foi desenvolvido utilizando:

Host: localhost

Usuário: root

Senha: (vazia)

Porta: 3306

Banco de Dados: ancp_teste

Configuração utilizada no arquivo de conexão:

<?php 
define('HOST', 'localhost');
define('USUARIO', 'root');
define('SENHA', '');
define('DB', 'ancp_teste');

$conexao = mysqli_connect(HOST, USUARIO, SENHA, DB) 
    or die('Não foi possível conectar');
?>

🚀 Como Rodar o Projeto

1️⃣ Instalar o XAMPP

Baixe e instale o XAMPP:
https://www.apachefriends.org/

Após instalar:

Inicie o Apache

Inicie o MySQL

2️⃣ Colocar o Projeto na Pasta do Servidor

Copie a pasta do projeto para:

C:\xampp\htdocs\

Exemplo:

C:\xampp\htdocs\ancpteste

3️⃣ Criar o Banco de Dados

Abra o MySQLYog

Link para baixar:

https://github.com/webyog/sqlyog-community/wiki/Downloads

Conecte com:

Host: localhost

Username: root

Senha: (vazia)

Port: 3306

Execute:

CREATE DATABASE ancp_teste;

Se necessário, crie a tabela:

CREATE TABLE animais (
    cga INT AUTO_INCREMENT PRIMARY KEY,
    serie CHAR(4) NOT NULL,
    rgn CHAR(16) NOT NULL,
    sexo INT NOT NULL,
    nome VARCHAR(24) NOT NULL,
    dt_nasc DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

4️⃣ Executar no Navegador

Abra:

http://localhost:8080/ancpteste


📌 Funcionalidades

✅ Cadastro de animais

✅ Listagem de registros

✅ Edição de dados

✅ Exclusão de registros

✅ Filtro por idade

✅ Validações de formulário

✅ Proteção básica contra SQL Injection

👨‍💻 Autor

Desenvolvido por Iago Ramos