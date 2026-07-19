# CakePHP + Swagger + MySQL

Base limpa para construir uma API REST com CakePHP 5, MySQL 8.4 e documentação OpenAPI no Swagger UI.

## Requisitos

- Docker com o plugin Docker Compose

## Como executar

```bash
docker compose up -d --build
docker compose exec app bin/cake migrations migrate
```

Depois, acesse:

- API: <http://localhost:8080/api/products>
- Swagger UI: <http://localhost:8081>
- Página inicial do CakePHP: <http://localhost:8080>
- MySQL: `localhost:3306` (banco, usuário e senha: `cakephp`)

## Teste rápido

Crie um produto:

```bash
curl -X POST http://localhost:8080/api/products \
  -H 'Content-Type: application/json' \
  -d '{"name":"Teclado mecânico","description":"ABNT2","price":299.90}'
```

Liste os produtos:

```bash
curl http://localhost:8080/api/products
```

## Comandos úteis

```bash
# Ver os logs
docker compose logs -f app

# Executar os testes
docker compose exec app composer test

# Parar os containers
docker compose down

# Parar e apagar também o banco local
docker compose down -v
```

## Estrutura principal

- `src/Controller/Api/ProductsController.php`: endpoints do CRUD
- `src/Model/`: entidade, tabela e validações
- `config/Migrations/`: estrutura do banco
- `config/routes.php`: rotas `/api/products`
- `docs/openapi.yaml`: contrato OpenAPI exibido pelo Swagger UI
- `compose.yaml`: aplicação, MySQL e Swagger UI

As credenciais do `compose.yaml` são apenas para desenvolvimento. Troque-as antes de publicar o projeto.
