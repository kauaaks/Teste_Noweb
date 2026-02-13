Passo a passo para rodar o projeto:
1️⃣ Clonar o repositório
git clone https://github.com/kauaaks/Teste_Noweb.git
cd Teste_Noweb

2️⃣ Instalar dependências PHP
composer install

3️⃣ Configurar variáveis de ambiente

Copie o .env.example para .env

Configure a conexão com o banco de dados no .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nome_do_banco
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha

4️⃣ Gerar a chave do Laravel
php artisan key:generate

5️⃣ Rodar migrations e seeders (opcional, para testes)
php artisan migrate --seed


Isso cria todas as tabelas e popula o banco com usuários, categorias e postagens de teste.

Para resetar tudo e popular novamente:

php artisan migrate:fresh --seed

6️⃣ Rodar o servidor local
php artisan serve


Por padrão, o Laravel abrirá em:

http://127.0.0.1:8000

7️⃣ Acessar o sistema

Interface web (Blade):

http://127.0.0.1:8000/postagens


Login/Cadastro web:

http://127.0.0.1:8000/login
http://127.0.0.1:8000/register
