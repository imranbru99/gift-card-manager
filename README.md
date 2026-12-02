# Clearlane

For retail in Istanbul, Clearlane uses Gift Card Manager instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Clearlane](docs/screenshots/dashboard.svg)

Gift Card Manager is the retail desk Clearlane runs in Istanbul, Turkey. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TRY. Tax is seeded as KDV at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Clearlane
- Admin at `/admin` with a dashboard that counts every book in TRY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CLEA-0024`
- Three roles: owner, lead, and floor
- Sample rows that name Clearlane and are not the rows of another app
- Chat on the public site
- Turkey profile: TRY, KDV 20%, timezone Europe/Istanbul, locale tr_TR, address 124 Istiklal Caddesi
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Clearlane uses Gift Card Manager to keep the day's work in Istanbul: the main record, the people who pay, the money in TRY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, KDV, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CLEA-0024`

This copy is seeded for Turkey (TRY, KDV 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Clearlane only.

## Books

### Gift Card Manager

Table `b0024_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Shelf price** (`shelf_price`, decimal)
- **Opened** (`opened_on`, date)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Gift Card Manager record 1 · Omar Hassan · Clearlane · 496.00
- Gift Card Manager record 2 · Layla Aziz · Clearlane · 520.00
- Gift Card Manager record 3 · Hassan Hassan · Clearlane · 544.00
- Gift Card Manager record 4 · Yara Aziz · Clearlane · 568.00

### Accounts · Gift Card Manager

Table `b0024_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Last visit** (`last_visit_on`, date)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Gift Card Manager party 1 · Karim Hassan · Clearlane · 507.00
- Gift Card Manager party 2 · Hiba Aziz · Clearlane · 531.00
- Gift Card Manager party 3 · Samir Hassan · Clearlane · 555.00
- Gift Card Manager party 4 · Dina Aziz · Clearlane · 579.00

### Money · Clearlane

Table `b0024_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Gift Card Manager cash 1 · Rashid Hassan · Clearlane · 518.00
- Gift Card Manager cash 2 · Salma Aziz · Clearlane · 542.00
- Gift Card Manager cash 3 · Farid Hassan · Clearlane · 566.00
- Gift Card Manager cash 4 · Amira Aziz · Clearlane · 590.00

### Crew · Istanbul

Table `b0024_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Gift Card Manager crew 1 · Omar Hassan Clearlane · Clearlane · 529.00
- Gift Card Manager crew 2 · Layla Aziz Clearlane · Clearlane · 553.00
- Gift Card Manager crew 3 · Hassan Hassan Clearlane · Clearlane · 577.00
- Gift Card Manager crew 4 · Yara Aziz Clearlane · Clearlane · 601.00

### Suppliers · Gift Card Manager

Table `b0024_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Gift Card Manager supply 1 · Karim Hassan Clearlane · Clearlane · 540.00
- Gift Card Manager supply 2 · Hiba Aziz Clearlane · Clearlane · 564.00
- Gift Card Manager supply 3 · Samir Hassan Clearlane · Clearlane · 588.00
- Gift Card Manager supply 4 · Dina Aziz Clearlane · Clearlane · 612.00

### Diary · Clearlane

Table `b0024_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Gift Card Manager diary 1 · Rashid Hassan Clearlane · Clearlane · 551.00
- Gift Card Manager diary 2 · Salma Aziz Clearlane · Clearlane · 575.00
- Gift Card Manager diary 3 · Farid Hassan Clearlane · Clearlane · 599.00
- Gift Card Manager diary 4 · Amira Aziz Clearlane · Clearlane · 623.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Clearlane Owner | admin@example.com | password | Every book, settings, and users |
| Omar Hassan Clearlane | manager@gift-card-manager.test | password | Money, crew, and suppliers |
| Layla Aziz Clearlane | staff@gift-card-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Gift Card Manager**. The first sample already there is “Gift Card Manager record 1 · Omar Hassan · Clearlane”.
3. The lead checks **Money · Clearlane** and marks what was paid.
4. Crew changes go on **Crew · Istanbul**. Supplier changes go on **Suppliers · Gift Card Manager**.
5. The day closes with a line on **Diary · Clearlane**.
6. Settings is where the owner changes the logo, the Turkey tax, or the TRY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Clearlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Clearlane uses it for the desk assistant: draft a reply, summarize **Diary · Clearlane**, or turn a retail note into a customer message in the language of Turkey.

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

Clearlane uses it when a TRY document has to print in the script Istanbul actually uses. An invoice prefix `CLEA-0024`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Gift Card Manager stay readable in the local script. A post, a knowledge article, or a record title from **Gift Card Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Clearlane in Istanbul
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in TRY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Turkey and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

