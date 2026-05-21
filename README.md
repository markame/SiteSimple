# Meu Blog Laravel

Aplicação simples de blog desenvolvida com Laravel, permitindo:

- Criar postagens
- Editar postagens
- Excluir postagens
- Upload de imagens
- Controle de status das postagens

---

## Requisitos

Antes de instalar, é necessário possuir:

- PHP 8.2+
- Composer
- MySQL ou MariaDB
- Git
- Node.js (opcional)

---

## Clonando o projeto

```bash
git clone https://github.com/markame/SiteSimple.git
```

Entre na pasta do projeto:

```bash
cd SEU_REPOSITORIO
```

---

## Instalando dependências

```bash
composer install
```

---

## Configurando o ambiente

Copie o arquivo `.env.example`:

```bash
cp .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

---

## Configurando o banco de dados

Edite o arquivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog
DB_USERNAME=root
DB_PASSWORD=
```

---

## Executando as migrations

```bash
php artisan migrate
```

---

## Configurando o storage das imagens

A aplicação utiliza upload de imagens.

Execute:

```bash
php artisan storage:link
```

---

## Iniciando o servidor

```bash
php artisan serve
```

A aplicação estará disponível em:

```text
http://127.0.0.1:8000
```

---

# Estrutura de Views

```text
resources/views/
│
├── index.blade.php
│
├── layouts/
│   └── app.blade.php
│
├── includes/
│   ├── header.blade.php
│   └── footer.blade.php
│
└── pages/
    └── create.blade.php
```

---

# Funcionalidades

## Postagens

- Cadastro
- Edição
- Exclusão
- Upload de imagem
- Status ativo/inativo

---

# Rotas principais

| Método | Rota | Descrição |
|---|---|---|
| GET | / | Página inicial |
| GET | /postagens/create | Tela administrativa |
| POST | /postagens | Criar postagem |
| PUT | /postagens/{id} | Atualizar postagem |
| DELETE | /postagens/{id} | Excluir postagem |

---

# Tecnologias utilizadas

- Laravel 13
- Blade
- PHP 8
- MySQL/MariaDB
- CSS

---

# Licença

Projeto desenvolvido para fins educacionais.
