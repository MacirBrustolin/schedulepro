# SchedulePro

API multiempresa para gerenciamento de agendamentos e reservas (barbearias, clínicas, consultórios, salões, etc.).

## Stack

- **Laravel 13** + **PHP 8.4**
- **PostgreSQL 16**
- **Redis** (cache, filas, sessão)
- **Laravel Sanctum** (auth API)
- **Spatie Laravel Data** (DTOs)
- **Scramble** (OpenAPI / Swagger)
- **Pest** (testes)
- **Docker Compose** (php-fpm, nginx, postgres, redis, mailpit, queue, scheduler)

## Subir com Docker

Pré-requisito: seu usuário precisa acessar o Docker daemon (`sudo usermod -aG docker $USER` e reabrir o terminal).

```bash
cp .env.example .env
# No Docker, DB_HOST/REDIS_HOST/MAIL_HOST já são sobrescritos pelo compose

make build
make up
```

Serviços:

| Serviço   | URL / porta              |
|-----------|--------------------------|
| API       | http://localhost:8080    |
| Docs API  | http://localhost:8080/docs/api |
| Mailpit   | http://localhost:8025    |
| Postgres  | localhost:5432           |
| Redis     | localhost:6379           |

Comandos úteis:

```bash
make migrate
make seed
make test
make shell
make logs
make artisan route:list
```

## Credenciais demo (após seed)

- **Email:** `owner@schedulepro.test`
- **Senha:** `password`

Defina `SEED_ON_START=true` no `.env` para popular automaticamente no boot do container.

## Arquitetura

```
Empresa → Funcionários → Serviços → Clientes → Agendamentos
```

Camadas:

- **Actions** — casos de uso (`CreateAppointmentAction`, `RegisterCompanyAction`, …)
- **Services** — orquestração (`AppointmentService`, `AvailabilityService`, …)
- **Repositories** — acesso a dados
- **DTOs** — Spatie Data
- **API Resources** — respostas JSON (nunca Models crus)
- **Policies** — autorização por empresa
- **Events / Listeners / Jobs / Notifications / Observers** — e-mails, lembretes, auditoria

## Endpoints principais (`/api/v1`)

### Auth
- `POST /auth/register` — cria empresa + owner
- `POST /auth/login`
- `POST /auth/logout`
- `GET /auth/me`
- `POST /auth/forgot-password` / `reset-password`

### Recursos (Bearer token)
- `GET|PUT /company`
- `CRUD /employees`, `/clients`, `/services`
- `CRUD /appointments` + `POST .../confirm|cancel|complete`
- `GET /availability?employee_id=&service_id=&date=`
- `GET /dashboard`
- `CRUD /employees/{id}/working-hours`

## Multi-tenant

Isolamento por `company_id` no usuário autenticado + middleware `company` + scopes `forCompany()` + Policies.

## Testes

```bash
make test
# ou localmente:
php artisan test
```

## Próximos diferenciais (hooks preparados)

Webhooks, Google Calendar / Outlook, Stripe / Mercado Pago / PIX, upload de avatar (S3), 2FA completo.
