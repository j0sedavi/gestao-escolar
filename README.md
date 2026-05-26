# Sistema de Gestão Escolar

Sistema web simples de gestão escolar desenvolvido com PHP puro, MySQL/MariaDB, PDO, HTML, CSS e JavaScript básico.

## Características

- Login administrativo com sessão protegida
- Painel inicial com indicadores básicos
- CRUD de alunos
- CRUD de professores
- CRUD de turmas
- Matrículas com filtro por aluno e turma
- Lançamento de notas com cálculo automático de média e situação
- Registro de frequência por aluno e turma
- Relatórios simples
- Interface institucional simples, inspirada em sistemas públicos tradicionais

## Estrutura

```text
escola/
  app/
    config/
    controllers/
    helpers/
    models/
    views/
  database/
    schema.sql
    seed.sql
  assets/
    css/
    js/
    img/
  index.php
  .htaccess
  .env.example
  README.md
```

## Requisitos

- PHP 8.0 ou superior
- MySQL ou MariaDB
- Extensão PDO MySQL habilitada

## Instalação

1. Crie um banco de dados MySQL/MariaDB.
2. Importe o schema:

```sql
SOURCE database/schema.sql;
```

3. Importe os dados iniciais:

```sql
SOURCE database/seed.sql;
```

4. Copie o arquivo `.env.example` para `.env`:

```bash
cp .env.example .env
```

No Windows, você também pode copiar manualmente e renomear o arquivo.

5. Ajuste as credenciais do banco no `.env`.

Exemplo:

```env
APP_NAME="Sistema de Gestao Escolar"
APP_URL="http://localhost:8000"
DB_HOST="127.0.0.1"
DB_PORT="3306"
DB_NAME="escola"
DB_USER="root"
DB_PASS=""
DB_CHARSET="utf8mb4"
```

## Execução local

Entre na pasta do projeto e rode o servidor embutido do PHP na raiz:

```bash
php -S localhost:8000
```

Depois acesse:

```text
http://localhost:8000
```

## Usuário administrador padrão

- Usuário: `admin`
- Senha: `admin123`

## Observações de segurança

- As senhas usam `password_hash` e `password_verify`
- As consultas usam PDO com prepared statements
- As páginas internas exigem sessão autenticada
- Os formulários usam token CSRF
- A saída HTML usa `htmlspecialchars`

## Observações

- O ambiente atual em que o projeto foi gerado não tinha o comando `php` disponível, então a aplicação foi estruturada para execução local, mas não pôde ser validada em runtime aqui.
- A aparência foi mantida intencionalmente simples, institucional e funcional.
