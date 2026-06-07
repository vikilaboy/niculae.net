# niculae.net — Project guide for AI agents

Personal **invoicing application** that generates multi-currency invoices for
freelance/consulting contracts. Its defining feature is automatic exchange-rate
handling against **BNR** (Banca Națională a României), so an invoice priced in a
foreign currency (e.g. EUR) is converted to the local currency (RON) using the
official BNR rate for the correct business day.

## Stack

- **Laravel 13** (13.14), **PHP 8.3+** (8.5 locally). MySQL 8.
- Auth: **Fortify** (login/register/password reset, 2FA in progress) + **Sanctum** (API tokens).
- Frontend build: **Laravel Mix 6** (`webpack.mix.js`, `npm run dev|prod`) — not Vite.
- i18n: `lang/` (Romanian + English); invoices render per language as `invoice-{lang}` Blade views.
- Dev env: **Laravel Sail** + custom `docker-compose.yaml` (php-fpm + nginx + traefik). DB host is `mysql8`.
- **Legacy app skeleton is intentionally retained** (`app/Http/Kernel.php`, `app/Console/Kernel.php`,
  `app/Exceptions/Handler.php`, classic `bootstrap/app.php`). Laravel 13 still supports this; we did
  **not** migrate to the slim Laravel 11+ structure. Don't "modernize" it unless explicitly asked.

## Core domain concepts

**Money is stored as integers.** Never store/compare money as floats.
- Prices (`item_price`, invoice `total`, line prices, taxes) are in **minor units ×100** ("cents").
  Divide by 100 for display.
- Currency rates are stored **×10000** (4-decimal precision). `CurrencyRate::getExchangeRate()`
  returns `value / 10000`; the updater writes `rawValue * 10000`.
- Display formatting goes through the global helper **`displayPrice($amount, $currencyCode = null)`**
  (`bootstrap/helpers.php`, uses `ro_RO` `NumberFormatter`). Pass amounts already divided by 100.

**BNR exchange rates.**
- `App\Models\CurrencyRate::getExchangeRate(Carbon $date, ?Currency $currency)` is the entry point:
  - returns `1` for the local currency (`$currency->is_local`);
  - BNR's rate published on day *N* applies to day *N+1*, so it looks up the **previous business day**
    (Mon → previous Fri, Sun → previous Fri, otherwise previous day), walking back up to 7 days if a
    rate is missing, then throws.
- `currency:update-rates` (`App\Console\Commands\Currency`) fetches BNR's 10-day XML feed and upserts
  one `CurrencyRate` per `auto_update` currency per day. Scheduled **daily 14:15 Europe/Bucharest**.
- Two BNR parsers exist: `App\Services\Bnr` (legacy, single-day `external_url`) and
  `App\Services\Bnr\{ExchangeRates,DailyRates,Rate}` (current, parses the 10-day feed).
- Feed URLs live in `config/app.php` under `currency` (`external_url`, `10_days_external_url`).

**Invoice flow.**
- `IndexController@index` builds an invoice **preview** from query params
  (`contract`, `issue-date`, `due-date`, `qty`, `invoice-batch`, `lang`, `product`, `inv-nr`, `status`),
  computes amounts in both contract and local currency, and renders `invoice-{lang}`.
  With `?save` it persists via `InvoiceService::create(...)` and redirects to `invoice.show`.
- `IndexController@show` renders a previously saved `Invoice`.
- `InvoiceService::getNextNumber(supplier, batch)` assigns invoice numbers per supplier/batch.
- Models: `Contract` (supplier/customer/currency/tax/`item_price`), `Invoice` + `InvoiceLine` +
  `InvoiceBatch`, `Company`, `Address`, `Currency`, `CurrencyRate`, `Tax`, `User`.
  Most domain models use `SoftDeletes`.

## Key paths

- `app/Http/Controllers/IndexController.php` — the whole invoice UI (only real controller; API dir is empty).
- `app/Services/` — `InvoiceService`, `Bnr.php`, `Bnr/`, `Period.php`.
- `app/Console/Commands/` — `Currency` (`currency:update-rates`), `Nbb`, `Rtf`, `PrimeHire`, `SubmitAndGo`.
- `app/Console/Kernel.php` — the schedule (all in Europe/Bucharest).
- `routes/web.php` — `/` (index) and `/show/{invoice}`. Auth/API routes are provided by Fortify/Sanctum.
- `database/migrations/` — 22 migrations. Several `..._change_*` migrations use `->change()`.
- `lang/`, `resources/views/invoice-*.blade.php` — per-language invoice templates.

## Running it

```bash
# Dependencies
composer install
npm install

# Dev environment (Docker). DB host is `mysql8`, so the app expects the DB container running.
./vendor/bin/sail up -d        # or: docker compose up -d

# Frontend assets (Laravel Mix, NOT Vite)
npm run dev                    # or: npm run prod

# Common artisan
php artisan migrate
php artisan currency:update-rates
php artisan schedule:list
```

## Testing

- **PHPUnit 12** (`phpunit.xml` uses the v10+ `<source>` schema for coverage).
- Run with `php artisan test` or `./vendor/bin/phpunit`.
- Coverage is currently only the default example tests. **Feature tests that hit `/` require a
  database** (the `contracts` table). Either bring up the Docker DB, or uncomment the
  `DB_CONNECTION=sqlite` / `:memory:` lines in `phpunit.xml` for fast isolated runs.

## Conventions

- Match existing style; run `./vendor/bin/pint` before committing (don't bulk-reformat unrelated files).
- Integer money everywhere (see above). Convert at the edges only.
- Currency conversion always goes through `CurrencyRate::getExchangeRate()` — don't reimplement the
  business-day logic.
- New scheduled jobs: add to `app/Console/Kernel.php` and assume Europe/Bucharest.

## Known tech debt / gotchas

- `config/database.php:62` references `PDO::MYSQL_ATTR_SSL_CA`, which emits a *deprecation notice on
  PHP 8.5*. Kept intentionally — the replacement `Pdo\Mysql::ATTR_SSL_CA` only exists on PHP 8.4+ and
  would break the supported PHP 8.3 floor. Harmless notice, not an error.
- `App\Models\CurrencyRate::$dates` uses the old `$dates` property, which Laravel no longer honors
  (use `$casts` instead). Comparisons currently rely on string dates, so it works — but cast `day`
  to a date if you touch this model.
- `spatie/laravel-query-builder` is a dependency with **no current usages** — candidate for removal.
- `barryvdh/laravel-dompdf` and `doctrine/dbal` were **removed** during the Laravel 13 upgrade
  (dompdf was unused; `->change()` is native in Laravel 11+).
- 2FA (Fortify) is **work in progress** (`app/Actions/Fortify`, `FortifyServiceProvider`,
  `config/fortify.php`, the two-factor columns migration, `User` model changes).
- Frontend is still on Laravel Mix; a Vite migration is a possible future task (out of scope so far).
