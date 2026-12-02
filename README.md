# Riverlane

Riverlane keeps Low Stock Alert on one screen so a retail team in Buenos Aires can see jobs, stock, and cash together.

![Dashboard of Riverlane](docs/screenshots/dashboard.svg)

Low Stock Alert is the retail desk Riverlane runs in Buenos Aires, Argentina. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ARS. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Riverlane
- Admin at `/admin` with a dashboard that counts every book in ARS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIVE-0011`
- Three roles: owner, lead, and floor
- Sample rows that name Riverlane and are not the rows of another app
- Chat on the public site
- Argentina profile: ARS, IVA 21%, timezone America/Argentina/Buenos_Aires, locale es_AR, address 111 Avenida Corrientes
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Riverlane uses Low Stock Alert to keep the day's work in Buenos Aires: the main record, the people who pay, the money in ARS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIVE-0011`

This copy is seeded for Argentina (ARS, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Riverlane only.

## Books

### Low Stock Alert

Table `b0011_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **On hand** (`on_hand`, int)
- **Priority** (`priority_band`, select)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Low Stock Alert record 1 · Mateo Silva · Riverlane · 249.00
- Low Stock Alert record 2 · Sofia Pereira · Riverlane · 273.00
- Low Stock Alert record 3 · Camila Silva · Riverlane · 297.00
- Low Stock Alert record 4 · Andre Pereira · Riverlane · 321.00

### Accounts · Low Stock Alert

Table `b0011_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Spend** (`lifetime_spend`, decimal)
- **Account note** (`account_note`, text)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Low Stock Alert party 1 · Lucia Silva · Riverlane · 260.00
- Low Stock Alert party 2 · Diego Pereira · Riverlane · 284.00
- Low Stock Alert party 3 · Valentina Silva · Riverlane · 308.00
- Low Stock Alert party 4 · Noah Pereira · Riverlane · 332.00

### Money · Riverlane

Table `b0011_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Low Stock Alert cash 1 · Isabella Silva · Riverlane · 271.00
- Low Stock Alert cash 2 · Leo Pereira · Riverlane · 295.00
- Low Stock Alert cash 3 · Maya Silva · Riverlane · 319.00
- Low Stock Alert cash 4 · Owen Pereira · Riverlane · 343.00

### Crew · Buenos Aires

Table `b0011_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Low Stock Alert crew 1 · Mateo Silva Riverlane · Riverlane · 282.00
- Low Stock Alert crew 2 · Sofia Pereira Riverlane · Riverlane · 306.00
- Low Stock Alert crew 3 · Camila Silva Riverlane · Riverlane · 330.00
- Low Stock Alert crew 4 · Andre Pereira Riverlane · Riverlane · 354.00

### Suppliers · Low Stock Alert

Table `b0011_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Low Stock Alert supply 1 · Lucia Silva Riverlane · Riverlane · 293.00
- Low Stock Alert supply 2 · Diego Pereira Riverlane · Riverlane · 317.00
- Low Stock Alert supply 3 · Valentina Silva Riverlane · Riverlane · 341.00
- Low Stock Alert supply 4 · Noah Pereira Riverlane · Riverlane · 365.00

### Diary · Riverlane

Table `b0011_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)

Sample rows already loaded:

- Low Stock Alert diary 1 · Isabella Silva Riverlane · Riverlane · 304.00
- Low Stock Alert diary 2 · Leo Pereira Riverlane · Riverlane · 328.00
- Low Stock Alert diary 3 · Maya Silva Riverlane · Riverlane · 352.00
- Low Stock Alert diary 4 · Owen Pereira Riverlane · Riverlane · 376.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Riverlane Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Silva Riverlane | manager@low-stock-alert-ops.test | password | Money, crew, and suppliers |
| Sofia Pereira Riverlane | staff@low-stock-alert-ops.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Low Stock Alert**. The first sample already there is “Low Stock Alert record 1 · Mateo Silva · Riverlane”.
3. The lead checks **Money · Riverlane** and marks what was paid.
4. Crew changes go on **Crew · Buenos Aires**. Supplier changes go on **Suppliers · Low Stock Alert**.
5. The day closes with a line on **Diary · Riverlane**.
6. Settings is where the owner changes the logo, the Argentina tax, or the ARS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Riverlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Riverlane uses it for the desk assistant: draft a reply, summarize **Diary · Riverlane**, or turn a retail note into a customer message in the language of Argentina.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Riverlane uses it when a ARS document has to print in the script Buenos Aires actually uses. An invoice prefix `RIVE-0011`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Low Stock Alert stay readable in the local script. A post, a knowledge article, or a record title from **Low Stock Alert** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Riverlane in Buenos Aires
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in ARS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Argentina and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

