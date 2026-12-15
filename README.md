# AutoCar – Melhores Modelos

Projeto acadêmico de catálogo de veículos com painel administrativo. O arquivo `database/autocar.sql` contém a estrutura e os dados necessários para abrir o projeto em outro computador.

## Como executar

1. Instale PHP, Composer e MySQL/MariaDB. Clone ou baixe este repositório do GitHub.
2. Na pasta do projeto, instale as dependências:

   ```bash
   composer install
   ```

3. Crie a configuração local. No PowerShell, use `Copy-Item env .env`; no macOS/Linux, use `cp env .env`.
4. Abra `.env` e configure `database.default.hostname`, `database.default.database`, `database.default.username`, `database.default.password` e `database.default.port`. Use o banco `autocar`.
5. Importe o banco incluído no projeto (o comando pede a senha do MySQL):

   ```bash
   mysql -u root -p < database/autocar.sql
   ```

   O SQL é uma cópia do banco configurado neste projeto: inclui as tabelas, todos os registros existentes e as contas já cadastradas. Importe em um banco vazio. Se preferir, baixe `database/autocar.sql` separadamente e importe pelo phpMyAdmin ou MySQL Workbench.
6. Inicie o site:

   ```bash
   php spark serve
   ```

7. Acesse o catálogo em <http://localhost:8080>.

As imagens usadas no catálogo também precisam estar no projeto: confira a pasta `public/images/cars` ao baixar ou enviar os arquivos ao GitHub.

## Entrar na área administrativa

Acesse <http://localhost:8080/admin/login> e use o acesso de avaliação:

| Campo | Acesso |
| --- | --- |
| E-mail | `rafaelwendel@gmail.com` |
| Senha | `meDeNota10pfvr` |

Após entrar, use o menu do painel para gerenciar veículos, marcas, modelos e usuários. Para cadastrar outro administrador, abra **Usuários** no painel. O endereço `/admin/primeiro-acesso` serve apenas para inicializar um banco sem usuários.

## O que há no banco

O dump foi exportado do banco local completo, incluindo a tabela de migrações e os dados já cadastrados (5 marcas, 10 modelos, 12 veículos e 2 usuários no momento da exportação). As fotos dos veículos estão nos arquivos do repositório; o SQL guarda seus caminhos relativos.

## Publicar no GitHub

Envie o README, o arquivo SQL e a pasta `public/images/cars` junto com o restante do projeto. Não envie `.env`, pois ele contém as configurações locais do banco.



