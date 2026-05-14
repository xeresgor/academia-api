# 🏋️ Sistema de Gestão de Academia — API RESTful

API RESTful em **Laravel 11** para gerenciamento completo de uma academia: alunos, instrutores, planos, matrículas e aulas, com autenticação via **Laravel Sanctum**.

---

## 📋 Sumário

1. [Tecnologias](#tecnologias)
2. [Pré-requisitos](#pré-requisitos)
3. [Instalação](#instalação)
4. [Estrutura do Projeto](#estrutura-do-projeto)
5. [Modelo de Dados](#modelo-de-dados)
6. [Autenticação](#autenticação)
7. [Endpoints da API](#endpoints-da-api)
8. [Padrão de Resposta](#padrão-de-resposta)
9. [Validações](#validações)
10. [Testando com Postman / Insomnia](#testando-com-postman--insomnia)

---

## 🛠️ Tecnologias

| Tecnologia        | Versão     | Finalidade                       |
| ----------------- | ---------- | -------------------------------- |
| PHP               | 8.2+       | Linguagem principal              |
| Laravel           | 11.x       | Framework MVC/API                |
| MySQL             | 8.x        | Banco de dados relacional        |
| Eloquent ORM      | Built-in   | Mapeamento objeto-relacional     |
| Laravel Sanctum   | 4.x        | Autenticação por token           |
| Composer          | 2.x        | Gerenciador de dependências      |

---

## ⚙️ Pré-requisitos

- PHP **8.2** ou superior
- Composer **2.x**
- MySQL **8.x** (ou MariaDB equivalente)
- Git

---

## 🚀 Instalação

### Passo 1 — Criar projeto Laravel base e copiar arquivos

```bash
# Cria um projeto Laravel 11 limpo
composer create-project laravel/laravel academia-api ok
cd academia-api

# Instala o Sanctum (no Laravel 11 é via comando install:api)
php artisan install:api
```

Em seguida, **substitua/copie** os arquivos deste pacote para dentro do projeto, mantendo a estrutura:

```
app/Http/Controllers/   → cole os Controllers
app/Http/Requests/      → cole os Form Requests
app/Models/             → cole os Models
app/Traits/             → cole o Trait ApiResponse
database/migrations/    → cole as migrations (apague as duplicadas geradas pelo Laravel)
database/seeders/       → cole o DatabaseSeeder
routes/api.php          → substitua pelo deste pacote
bootstrap/app.php       → substitua pelo deste pacote
```

### Passo 2 — Configurar o `.env`

```bash
cp .env.example .env
php artisan key:generate
```

Edite o `.env` com os dados do seu MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=academia
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

### Passo 3 — Criar o banco e rodar migrations

```bash
# Crie o banco "academia" no MySQL antes
mysql -u root -p -e "CREATE DATABASE academia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Roda as migrations
php artisan migrate

# Popula com dados de demonstração
php artisan db:seed
```

### Passo 4 — Subir o servidor

```bash
php artisan serve
```

A API estará disponível em **http://127.0.0.1:8000/api**.

---

## 📁 Estrutura do Projeto

```
academia-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php       ← Login, registro, logout
│   │   │   ├── AlunoController.php      ← CRUD alunos
│   │   │   ├── InstrutorController.php  ← CRUD instrutores
│   │   │   ├── PlanoController.php      ← CRUD planos
│   │   │   ├── MatriculaController.php  ← CRUD matrículas
│   │   │   └── AulaController.php       ← CRUD aulas
│   │   └── Requests/                    ← Form Requests com validações
│   ├── Models/
│   │   ├── User.php
│   │   ├── Aluno.php
│   │   ├── Instrutor.php
│   │   ├── Plano.php
│   │   ├── Matricula.php
│   │   └── Aula.php
│   └── Traits/
│       └── ApiResponse.php              ← Padroniza respostas JSON
├── database/
│   ├── migrations/                      ← Schema com chaves estrangeiras
│   └── seeders/
│       └── DatabaseSeeder.php           ← Dados de demonstração
└── routes/
    └── api.php                          ← Rotas da API
```

---

## 🗂️ Modelo de Dados

### Relacionamentos

| Tabela      | Relacionamento                                 |
| ----------- | ---------------------------------------------- |
| users       | 1:1 com `alunos`, 1:1 com `instrutores`        |
| alunos      | N:1 com `users`, 1:N com `matriculas`          |
| instrutores | N:1 com `users`, 1:N com `aulas`               |
| planos      | 1:N com `matriculas`                           |
| matriculas  | N:1 com `alunos`, N:1 com `planos`, 1:N `aulas`|
| aulas       | N:1 com `matriculas`, N:1 com `instrutores`    |

> 💡 **N:N opcional:** Há uma migration extra `aluno_aula` que cria relacionamento N:N entre alunos e aulas (presença/frequência). Use se a especificação exigir N:N.

---

## 🔐 Autenticação

A API usa **Laravel Sanctum** com tokens Bearer.

### Fluxo:

1. Usuário faz `POST /api/register` → recebe um token
2. Em todas as requisições subsequentes, envia o header:

   ```
   Authorization: Bearer SEU_TOKEN_AQUI
   ```

3. Para encerrar sessão: `POST /api/logout`

---

## 🌐 Endpoints da API

### 🔑 Autenticação

| Método | Rota             | Auth   | Descrição                   |
| ------ | ---------------- | ------ | --------------------------- |
| POST   | `/api/register`  | ❌      | Cadastra novo usuário       |
| POST   | `/api/login`     | ❌      | Faz login e retorna token   |
| POST   | `/api/logout`    | ✅      | Revoga o token atual        |
| GET    | `/api/me`        | ✅      | Dados do usuário autenticado|

### 👥 Alunos

| Método | Rota                  | Descrição                    |
| ------ | --------------------- | ---------------------------- |
| GET    | `/api/alunos`         | Lista todos os alunos        |
| POST   | `/api/alunos`         | Cadastra novo aluno          |
| GET    | `/api/alunos/{id}`    | Exibe aluno + matrículas     |
| PUT    | `/api/alunos/{id}`    | Atualiza aluno               |
| DELETE | `/api/alunos/{id}`    | Remove aluno                 |

### 🧑‍🏫 Instrutores

| Método | Rota                       | Descrição                  |
| ------ | -------------------------- | -------------------------- |
| GET    | `/api/instrutores`         | Lista todos os instrutores |
| POST   | `/api/instrutores`         | Cadastra novo instrutor    |
| GET    | `/api/instrutores/{id}`    | Exibe instrutor + aulas    |
| PUT    | `/api/instrutores/{id}`    | Atualiza instrutor         |
| DELETE | `/api/instrutores/{id}`    | Remove instrutor           |

### 💳 Planos

| Método | Rota                | Descrição              |
| ------ | ------------------- | ---------------------- |
| GET    | `/api/planos`       | Lista todos os planos  |
| POST   | `/api/planos`       | Cadastra novo plano    |
| GET    | `/api/planos/{id}`  | Exibe plano específico |
| PUT    | `/api/planos/{id}`  | Atualiza plano         |
| DELETE | `/api/planos/{id}`  | Remove plano           |

### 📋 Matrículas

| Método | Rota                     | Descrição                     |
| ------ | ------------------------ | ----------------------------- |
| GET    | `/api/matriculas`        | Lista todas as matrículas     |
| POST   | `/api/matriculas`        | Cadastra nova matrícula       |
| GET    | `/api/matriculas/{id}`   | Exibe matrícula + aulas       |
| PUT    | `/api/matriculas/{id}`   | Atualiza matrícula            |
| DELETE | `/api/matriculas/{id}`   | Remove matrícula              |

### 📅 Aulas

| Método | Rota                | Descrição              |
| ------ | ------------------- | ---------------------- |
| GET    | `/api/aulas`        | Lista todas as aulas   |
| POST   | `/api/aulas`        | Cadastra nova aula     |
| GET    | `/api/aulas/{id}`   | Exibe aula específica  |
| PUT    | `/api/aulas/{id}`   | Atualiza aula          |
| DELETE | `/api/aulas/{id}`   | Remove aula            |

---

## 📦 Padrão de Resposta

Todas as respostas seguem o formato padronizado do Trait `ApiResponse`:

### ✅ Sucesso
```json
{
  "success": true,
  "message": "Operação realizada com sucesso",
  "data": { ... }
}
```

### ❌ Erro
```json
{
  "success": false,
  "message": "Dados inválidos",
  "errors": {
    "campo": ["Mensagem de erro"]
  }
}
```

### Códigos HTTP utilizados

| Código | Significado                              |
| ------ | ---------------------------------------- |
| 200    | OK — Operação bem-sucedida               |
| 201    | Created — Recurso criado                 |
| 204    | No Content — Removido                    |
| 400    | Bad Request — Erro genérico              |
| 401    | Unauthorized — Não autenticado           |
| 404    | Not Found — Recurso não encontrado       |
| 422    | Unprocessable Entity — Validação falhou  |

---

## ✅ Validações

| Recurso     | Regra                                                                     |
| ----------- | ------------------------------------------------------------------------- |
| Aluno       | `user_id` único; `data_nascimento` deve ser anterior a hoje               |
| Instrutor   | `user_id` único; `especialidade` obrigatória                              |
| Plano       | `preco` ≥ 0; `duracao_dias` ≥ 1                                           |
| Matrícula   | `data_fim` > `data_inicio`; `status` ∈ {ativa, inativa, suspensa}         |
| Aula        | `vagas` ≥ 1; `horario` válido                                             |
| User        | `email` único; `password` mínimo 8 caracteres + confirmação               |

---

## 🧪 Testando com Postman / Insomnia

### Exemplo 1 — Registro
```http
POST /api/register
Content-Type: application/json

{
  "name": "Lucas Silva",
  "email": "lucas@example.com",
  "password": "senha1234",
  "password_confirmation": "senha1234"
}
```

### Exemplo 2 — Login
```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@academia.com",
  "password": "senha1234"
}
```

Resposta:
```json
{
  "success": true,
  "message": "Login realizado com sucesso",
  "data": {
    "user": { ... },
    "token": "1|xxxxxxxxxxxxxxxxxxxxxxx",
    "token_type": "Bearer"
  }
}
```

### Exemplo 3 — Listar alunos (autenticado)
```http
GET /api/alunos
Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxxxxx
Accept: application/json
```

### Exemplo 4 — Criar matrícula
```http
POST /api/matriculas
Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxxxxx
Content-Type: application/json
Accept: application/json

{
  "aluno_id": 1,
  "plano_id": 1,
  "data_inicio": "2026-05-01",
  "data_fim": "2026-06-01",
  "status": "ativa"
}
```

---

## 👤 Usuários de Teste (após `db:seed`)

| Tipo       | Email                  | Senha       |
| ---------- | ---------------------- | ----------- |
| Admin      | admin@academia.com     | senha1234   |
| Instrutor  | carlos@academia.com    | senha1234   |
| Instrutor  | mariana@academia.com   | senha1234   |
| Aluno      | joao@aluno.com         | senha1234   |
| Aluno      | beatriz@aluno.com      | senha1234   |

---

## 📝 Observações Finais

- Todas as senhas são armazenadas com **hash bcrypt** (cast `hashed`).
- Foreign keys com `ON DELETE CASCADE` garantem integridade referencial.
- Eager loading com `with()` evita o problema **N+1**.
- Form Requests separam validação dos controllers (Single Responsibility).
- O Trait `ApiResponse` centraliza a montagem das respostas JSON.

---

**Equipe Extensionista** — Disciplina de SOA | 2026
