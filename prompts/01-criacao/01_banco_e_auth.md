---

### 2. Arquivo: `01_banco_e_auth.md`

```markdown
# 01 - Banco de Dados e Autenticação

## Objetivo
Estruturar o banco de dados inicial e o sistema de autenticação utilizando Laravel Socialite para login rápido.

## Modelagem de Dados

### Tabela `users` (Alterar migration original)
Adicione os seguintes campos à tabela padrão:
- `creci` (string, nullable)
- `whatsapp` (string, nullable)
- `avatar_path` (string, nullable) - Para a foto de perfil.
- `logo_path` (string, nullable) - Para a logo da imobiliária.
- `credits` (integer, default: 3) - Saldo de gerações do usuário.

### Tabela `properties` (Histórico de Imóveis)
Crie a model e migration `Property` com:
- `id` (uuid ou ulid)
- `user_id` (foreign key)
- `raw_input` (text) - O texto bruto ou transcrito.
- `portal_text` (text, nullable)
- `instagram_text` (text, nullable)
- `whatsapp_text` (text, nullable)
- `pdf_path` (string, nullable)
- `timestamps`

## Autenticação (Socialite)
- Instale o pacote `laravel/socialite`.
- Crie o `SocialAuthController` com os métodos `redirect()` e `callback()` para o provider do Google.
- Regra: Se o e-mail não existir, crie o usuário. Se existir, faça o login.

## Rotas Necessárias
- `GET /login` -> View de login (botão Google).
- `GET /auth/google` -> Redirecionamento Socialite.
- `GET /auth/google/callback` -> Callback Socialite.
- `GET /dashboard` -> Tela inicial após login (protegida por middleware `auth`).
