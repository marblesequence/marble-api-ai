# MarbleSequence — AI Model API & Inference Gateway

**MarbleSequence** (`https://marblesequence.com`) is a Laravel 13 operational web platform for managing AI model registries, API endpoints, credential ownership, model configurations, inference request logs, usage analytics, billing, and deployments.

- **Company:** Marble Sequence Technologies
- **Founder:** Kavin Rajendran (Founded February 19, 2024)
- **Americas HQ:** Marble Sequence Technologies Inc., 101 California Street, San Francisco, CA 94111, USA (`+1 415 104 0247`)
- **APAC Engineering:** Marble Sequence Technologies (Pvt) Ltd, No. 42, Peradeniya Road, Kandy, Sri Lanka, 20000 (`+94 81 083 0247`)

---

## Dashboard Access & RBAC Roles

Open `/login` to sign in to the management console (`/dashboard`). The login screen includes Cloudflare Turnstile protection and quick role selectors. Default password for seeded workspace accounts: `password`.

| Role | Email | Model Registry | API Endpoints | API Keys | Configurations | Requests | Delete / System |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Administrator** | `admin@marblesequence.com` | Full CRUD | Full CRUD | Full CRUD & Revoke | Full CRUD | Read, Log, Export, Delete | Full access, Inquiries, Migrations |
| **ML Engineer** | `ml@marblesequence.com` | Create / Edit | Create / Edit | Read | Create / Edit | Read, Log, Export | Read-only |
| **Developer** | `dev@marblesequence.com` | Read | Read | Create, Toggle, Delete own | Read | Read, Log, Export | Own keys only |
| **Viewer** | `viewer@marblesequence.com` | Read | Read | Masked read | Read | Read & Export | Read-only |

---

## Dashboard Modules

### 1. Overview & Performance Analytics (`/dashboard`)
- Live SQL KPI cards for Registered Models, API Endpoints, API Keys, and Configurations.
- Summary banner displaying total logged requests, 2xx success rate, average latency, and total token volume.
- **14-day Inference Request Volume chart** comparing `2xx OK` vs `4xx/5xx` daily counts.
- **Model Usage Distribution** bars and SQL-computed **HTTP 2xx Success Ring** with endpoint health breakdown (`Active`, `Degraded`, `Inactive`).
- Recent Inference Requests ledger and live Activity feed.

### 2. Model Registry (`/dashboard/models`)
- Full CRUD for AI models with semantic version tags, modality category (`LLM`, `Code`, `Vision`, `Embeddings`), engineering owner, context window size, serving runtime metadata (NVIDIA Dynamo, NIM, Triton, TensorRT-LLM, CUDA), and status (`Active`, `Staging`, `Deprecated`).
- Search by name, slug, owner, or version with category and status filters.

### 3. API Endpoint Management (`/dashboard/endpoints`)
- Register versioned gateway URLs with strict HTTP/HTTPS URL validation, HTTP method (`POST`, `GET`, `PUT`), bound model relationship, environment (`production`, `staging`, `development`), region, target latency, and health status (`active`, `degraded`, `inactive`).
- Filterable by environment, status, and keyword.

### 4. API Key Management (`/dashboard/keys`)
- Generates prefixed tokens (`ms_live_`, `ms_stg_`, `ms_dev_`).
- Plaintext token is displayed **once** on creation with a copy button; only the **SHA-256 hash** and masked prefix (`ms_live_••••XXXX`) are persisted in SQL.
- Track owner name/email, rate limit (RPM), optional expiration date, and instant **Activate / Revoke** toggle (`PATCH /dashboard/keys/{apiKey}/toggle`).

### 5. Inference Request History (`/dashboard/requests`)
- Chronological, filterable audit ledger storing `request_uid`, bound model, endpoint, API key prefix, environment, latency (ms), prompt/completion/total tokens, HTTP status code, and UTC timestamp.
- Manual request logger modal that automatically computes `total_tokens = prompt_tokens + completion_tokens` and updates the API key's `last_used_at`.
- Streaming **CSV export** at `/dashboard/requests/export`.

### 6. Configuration Management (`/dashboard/configs`)
- Manage validated inference profiles linked to models and optional endpoints.
- Strict server-side validation for `temperature` (`0–2`), `top_p` (`0–1`), `max_tokens` (`64–128000`), `timeout_ms` (`500–120000`), `retry_attempts` (`0–5`), and valid JSON `extra_params`.
- Every update automatically increments the configuration `revision` number.

### 7. Activity & Audit (`/dashboard/activity`)
- Filterable audit log recording actor, action, resource type, subject label, details, and IP address across authentication and CRUD mutations.
- Administrator-only tabs to review landing page **Contact Inquiries** and **Newsletter Subscribers**.

### 8. Billing & Stripe Sandbox (`/dashboard/billing`)
- Manages workspace subscriptions (`Developer`, `Model Endpoint Management`, `Enterprise Inference Management`) and invoice history backed by `subscriptions` and `billing_invoices` tables.
- **Dual-Mode Stripe Sandbox:**
  - When live Stripe test keys (`STRIPE_KEY`, `STRIPE_SECRET` starting with `sk_test_`) are configured in `.env`, checkout creates a real **Stripe Checkout Session** via the Stripe REST API.
  - Otherwise, checkout opens the built-in interactive **Stripe Test Checkout** (`/dashboard/billing/sandbox/{invoice}`) supporting official test cards (`4242 4242 4242 4242` approve, `4000 0000 0000 0002` decline).
- HMAC-verified webhook handler at `POST /stripe/webhook` (CSRF-excluded) for `checkout.session.completed` and `customer.subscription.deleted`.
- Printable invoice receipts at `/dashboard/billing/invoices/{invoice}`.

### 9. Database Migrations & Deployment Manager (`/dashboard/migrations`)
- Administrator-only UI displaying migration counts (`Total`, `Applied`, `Pending`, `Latest Batch`) and file-by-file status table.
- One-click action buttons for:
  - **Run Pending Migrations** (`php artisan migrate --force`)
  - **Run Seeder** (`MarbleSequenceSeeder`)
  - **Clear Caches** (`php artisan optimize:clear`)
  - **Rollback 1 Step** (safe single batch rollback)
- **Automatic Deploy Route:** `GET /deploy/migrate?token=YOUR_DEPLOY_MIGRATE_TOKEN` (also accessible directly by an authenticated Administrator). Returns an HTML report in the browser or JSON when requested with `Accept: application/json`.

### 10. Global Search (`/dashboard/search`)
- Press `Ctrl+K` (or `Cmd+K`) anywhere in the dashboard to jump directly to matching Models, API Endpoints, API Keys, and Inference Requests.

### UI & Controls
- Collapsible forest-emerald sidebar (`#14201c`) with 6-tile Quick Access grid and mobile off-canvas drawer.
- Light / Dark theme toggle persisted in `localStorage`.
- RBAC-aware Quick Create dropdown menu in the top header.

---

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Visit:
- Landing website: `http://127.0.0.1:8000`
- Dashboard login: `http://127.0.0.1:8000/login`

---

## Environment Configuration

Key variables in `.env`:

```env
# SMTP Email Notifications
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.marblesequence.com
MAIL_PORT=587
MAIL_USERNAME=hello@marblesequence.com
MAIL_PASSWORD=replace-with-smtp-password
MAIL_FROM_ADDRESS="hello@marblesequence.com"
MAIL_ADMIN_ADDRESS="enterprise@marblesequence.com"

# Cloudflare Turnstile (Contact, Newsletter & Login)
TURNSTILE_ENABLED=true
TURNSTILE_SITE_KEY=1x00000000000000000000AA
TURNSTILE_SECRET_KEY=1x0000000000000000000000000000000AA

# Stripe Sandbox
STRIPE_KEY=pk_test_replace_with_your_stripe_sandbox_key
STRIPE_SECRET=sk_test_replace_with_your_stripe_sandbox_secret
STRIPE_WEBHOOK_SECRET=whsec_replace_with_your_webhook_secret
STRIPE_CURRENCY=usd

# Automatic Migration Route Token (/deploy/migrate?token=...)
DEPLOY_MIGRATE_TOKEN=change-this-secret-token
```

---

## Testing

Run the full automated PHPUnit suite (landing website, dashboard CRUD, RBAC enforcement, Turnstile/mailables, Stripe sandbox & webhooks, and migration routes):

```bash
php artisan test
```

---

## Automatic cPanel Deployment (GitHub Actions Delta/Diff)

Pushes to `main` trigger [`.github/workflows/deploy-cpanel.yml`](.github/workflows/deploy-cpanel.yml), which builds PHP 8.4 production dependencies and Vite assets, then performs a delta/diff FTPS sync using `.ftp-deploy-sync-state.json`.

Required GitHub Repository Secrets:
- `FTP_SERVER`
- `FTP_USERNAME`
- `FTP_PASSWORD`

Optional GitHub Repository Secret:
- `DEPLOY_MIGRATE_URL` — e.g. `https://marblesequence.com/deploy/migrate?token=YOUR_DEPLOY_MIGRATE_TOKEN` (automatically runs pending migrations after every deploy when set).
