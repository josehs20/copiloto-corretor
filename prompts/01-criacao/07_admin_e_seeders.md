# 07 - Painel Admin e Seeders

## Objetivo
Criar o centro de comando absoluto da plataforma, proteger rotas administrativas e popular o banco de dados via Seeders para garantir um ambiente pronto para testes imediatos.

## 1. Modificação na Estrutura (Tabela `users`)
- Atualize a migration de usuários detalhada no documento `01` para incluir o campo de controle de perfil.
- Adicione a coluna `role` (string, default: 'client'). Os valores permitidos serão apenas `client` ou `admin`.

## 2. Controle de Acesso (Middleware)
- Crie o middleware `app/Http/Middleware/CheckAdmin.php`.
- Lógica estrita: Se o usuário autenticado não tiver `$user->role === 'admin'`, aborte a requisição com `abort(403, 'Acesso negado.')`.
- Registre o alias do middleware no `bootstrap/app.php` (no Laravel 11/12).

## 3. Estrutura de Seeders (`database/seeders/`)
Garanta que o ambiente de desenvolvimento seja populado automaticamente:
- **`AdminUserSeeder`**: Cria o usuário administrador raiz. (Ex: email `admin@imobia.com`, senha `password`, role `admin`, créditos `99999`).
- **`ClientUserSeeder`**: Usa a `UserFactory` para gerar 15 corretores fictícios (role `client`), variando o saldo de créditos.
- **`PropertySeeder`**: Gera alguns registros falsos na tabela `properties` atrelados a esses clientes, para que o gráfico do painel admin não fique vazio.
- O `DatabaseSeeder.php` deve chamar todas essas classes em ordem lógica.

## 4. Rotas e Controllers Administrativos
- Defina um grupo de rotas isolado no `web.php` usando `Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(...)`.
- **`Admin\DashboardController.php`**: 
  - Retorna métricas globais vitais na view `index`: Total de Usuários, Total de Anúncios Gerados (contagem da tabela `properties`) e Créditos Totais Disponíveis no sistema.
- **`Admin\UserController.php`**: 
  - Lógica de CRUD (Foco total no `index`, `edit` e `update`).
  - O administrador DEVE poder alterar manualmente o campo `credits` de qualquer corretor (para resolver problemas de pagamento ou dar bônus).
  - O administrador DEVE ter acesso ao histórico de anúncios (Properties) de um corretor específico para auditoria.

## 5. UI/UX do Painel Admin (Views Blade)
- Armazene as views em `resources/views/admin/`.
- O layout (`admin.layouts.app`) deve continuar usando Bootstrap 5 limpo, porém estruturalmente diferente do layout do cliente (ex: use um layout de Sidebar fixa à esquerda em tom Grafite Escuro) para que visualmente o administrador saiba imediatamente onde está.
- Crie as telas: 
  - `admin.dashboard` (Cards de métricas e tabelas de últimas gerações globais).
  - `admin.users.index` (Tabela de usuários com barra de busca, paginação e botões de ação rápidos "Gerenciar Créditos" / "Excluir").