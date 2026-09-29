# HM-Helper API — Brand Server Mock (Laravel 12)

A Laravel 12 REST API that simulates the **remote brand servers** of the HM-HELPER project.
Each instance represents one brand and exposes token-protected endpoints returning structured
**mock data per site** (e.g. `site_fr`, `site_ma`, `site_us`). It lets the HM-HELPER orchestrator
be developed and tested without access to real production databases.

> A French write-up of the original specification is available in
> [`Hm-helper Api – Readme.pdf`](./Hm-helper%20Api%20%E2%80%93%20Readme.pdf).

---

## Features

- **Client info module** — look up a customer by email or unique key across one or more sites
  (subscription status, key dates, orders & revenue, email engagement, profile)
- **Orders module** — look up orders by email, key or order reference
- **Token authentication** — `api_token` field *or* `Authorization: Bearer` header,
  multiple tokens supported, constant-time comparison
- **Fully configurable** — tokens, sites and mock identifiers come from `.env`, nothing is hardcoded
- **Standardised response** — first-level keys are always site identifiers
- Feature tests covering auth, validation and both endpoints

---

## Tech stack

| | |
|---|---|
| Language | PHP 8.2+ |
| Framework | Laravel 12 |
| Tests | PHPUnit 11 |

---

## Getting started

```bash
cd hm-helper-api
composer install
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set at least your API token(s):

```dotenv
HM_API_TOKENS=my-secret-token,another-brand-token
HM_SITES=site_fr,site_ma,site_us
HM_MOCK_CLIENT_EMAIL=john@doe.com
HM_MOCK_CLIENT_KEY=KEY_123
```

| Variable | Description | Default |
|---|---|---|
| `HM_API_TOKENS` | Comma-separated list of accepted tokens (**required**) | — |
| `HM_SITES` | Sites queried when a request omits `sites` | `site_fr,site_ma,site_us` |
| `HM_MOCK_CLIENT_EMAIL` | Email of the fake customer | `john@doe.com` |
| `HM_MOCK_CLIENT_KEY` | Unique key of the fake customer | `KEY_123` |

Run the server:

```bash
php artisan serve        # http://127.0.0.1:8000
```

Run the tests:

```bash
php artisan test
```

---

## API

All endpoints require a valid token, sent either as a JSON field `api_token` or as a
`Authorization: Bearer <token>` header. An invalid token returns:

```json
{ "error": "Invalid API token" }
```

### `POST /api/client` — Client info

| Field | Type | Required | Description |
|---|---|---|---|
| `email` | string | one of `email` / `key` | Customer email |
| `key` | string | one of `email` / `key` | Customer unique key |
| `sites` | string[] | no | Sites to query (defaults to `HM_SITES`) |

```bash
curl -X POST http://127.0.0.1:8000/api/client \
  -H "Authorization: Bearer my-secret-token" \
  -H "Content-Type: application/json" \
  -d '{"email":"john@doe.com","sites":["site_fr","site_ma"]}'
```

```json
{
  "site_fr": {
    "statuts": { "abonnement": "actif", "ban": false, "quarantaine": false },
    "dates": { "inscription": "2024-01-15", "desabonnement": null, "reabonnement": null },
    "activite_commerciale": { "nombre_commandes": 9, "ca_genere": 4364.19 },
    "activite_emails": { "envoyes": 97, "ouverts": 65, "cliques": 32 },
    "profil": { "prenom": "John", "nom": "Doe", "email": "john@doe.com", "telephone": "0600000000", "pays": "FR" }
  },
  "site_ma": { "...": "..." }
}
```

Unknown customer → `{ "site_fr": { "message": "Client non trouvé" } }`

### `POST /api/orders` — Orders

| Field | Type | Required | Description |
|---|---|---|---|
| `email` / `key` / `order_ref` | string | at least one | Search criterion |
| `sites` | string[] | no | Sites to query (defaults to `HM_SITES`) |

Returns, per site, a list of orders with status, internal & payment references,
purchase/delivery/open dates, product and tracking info.

---

## Project structure

```
hm-helper-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/        ClientController, OrderController
│   │   ├── Middleware/         ApiTokenMiddleware
│   │   └── Requests/           ClientSearchRequest, OrderSearchRequest (validation)
│   └── Services/               ClientService, OrderMockService (mock data)
├── config/hm.php               tokens, sites, mock identifiers (from .env)
├── routes/api.php
└── tests/Feature/ApiTest.php
```

To plug in a real data source, replace `ClientService` / `OrderMockService` with
implementations backed by the brand's database — controllers and validation stay unchanged.
