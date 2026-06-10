# 00 - Infraestrutura e Ambiente (Docker + Laravel)

## Objetivo
Configurar um ambiente Docker enxuto focado em performance e baixo consumo de recursos, utilizando SQLite como banco de dados principal.

## Stack Técnica
- Imagem base PHP: `php:8.3-fpm` (ou 8.2).
- Servidor Web: Nginx.
- Cache/Filas: Redis.
- Banco de Dados: SQLite (arquivo local `database/database.sqlite`). NENHUM container MySQL ou PostgreSQL deve ser criado.

## Arquivos para Criação/Edição

### 1. `docker-compose.yml`
- Crie o serviço `app` (PHP-FPM) mapeando o volume do projeto de forma otimizada para Linux.
- Crie o serviço `web` (Nginx) rodando na porta 8000.
- Crie o serviço `redis` (imagem `redis:alpine`).
- Não inclua banco de dados relacional no docker-compose.

### 2. `Dockerfile`
- Instale as extensões PHP essenciais: `pdo_sqlite`, `mbstring`, `exif`, `pcntl`, `bcmath`, `gd`, `redis`.
- Configure a instalação do Composer.

### 3. `.env` e `.env.example`
Ajuste as seguintes variáveis:
```env
DB_CONNECTION=sqlite
# DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD devem ser removidos ou comentados.

CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
REDIS_HOST=redis

OPENAI_API_KEY=