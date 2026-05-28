# Gift Card API — Microsserviço GameVerse

API REST para criar gift cards, consultar saldo por código e realizar resgates.

## Autenticação

Todas as rotas exigem `Authorization: Bearer <access_token>` (JWT RS256 do Auth GameVerse).

Variáveis obrigatórias:

```env
JWT_ISSUER=https://auth.local
JWT_AUDIENCE=internal-apis
JWT_PUBLIC_KEY_PEM="-----BEGIN PUBLIC KEY-----\n...\n-----END PUBLIC KEY-----"
```

## Rotas (`/api`)

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | `/giftcards` | Lista gift cards do usuário autenticado (`sub`) |
| POST | `/giftcards` | Cria gift card `{ "balance": 100 }` |
| GET | `/giftcards/{code}` | Consulta por código |
| POST | `/giftcards/redeem/{code}` | Resgata `{ "amount": 25 }` |

## Railway

1. Serviço Laravel + PostgreSQL no mesmo projeto.
2. **Settings → Networking → Generate Domain** no serviço da API (sem domínio público, o edge retorna `Application not found` e o browser mostra erro de CORS).
3. No serviço da API, referencie `DATABASE_URL` do Postgres (variável privada).
4. Release command: `php artisan migrate --force`
5. Variáveis JWT iguais ao Nuxt (`JWT_ISSUER` = URL da Vercel do auth).
6. No Nuxt: `NUXT_PUBLIC_GIFT_CARD_API_URL=https://giftcardapipedro-production.up.railway.app/api`

```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...
APP_URL=https://sua-url.up.railway.app
DB_CONNECTION=pgsql
DATABASE_URL=${{Postgres.DATABASE_URL}}
```

## Desenvolvimento local

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
php artisan test
```
