# Amberlane

Open Amberlane when the shop in London needs Daily Sales Report handled beside payroll, vendors, and the week's cash.

![Dashboard of Amberlane](docs/screenshots/dashboard.svg)

Daily Sales Report is the retail desk Amberlane runs in London, United Kingdom. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GBP. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Amberlane
- Admin at `/admin` with a dashboard that counts every book in GBP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `AMBE-0013`
- Three roles: owner, lead, and floor
- Sample rows that name Amberlane and are not the rows of another app
- Chat on the public site
- United Kingdom profile: GBP, VAT 20%, timezone Europe/London, locale en_GB, address 113 High Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Amberlane uses Daily Sales Report to keep the day's work in London: the main record, the people who pay, the money in GBP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `AMBE-0013`

This copy is seeded for United Kingdom (GBP, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Amberlane only.

## Books

### Daily Sales Report

Table `b0013_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **On hand** (`on_hand`, int)
- **Quantity** (`quantity_count`, int)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Daily Sales Report record 1 · Elena Keller · Amberlane · 287.00
- Daily Sales Report record 2 · Jonas Lind · Amberlane · 311.00
- Daily Sales Report record 3 · Ines Keller · Amberlane · 335.00
- Daily Sales Report record 4 · Hugo Lind · Amberlane · 359.00

### Accounts · Daily Sales Report

Table `b0013_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Spend** (`lifetime_spend`, decimal)
- **Owner** (`owner_name`, string)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Daily Sales Report party 1 · Greta Keller · Amberlane · 298.00
- Daily Sales Report party 2 · Luca Lind · Amberlane · 322.00
- Daily Sales Report party 3 · Freya Keller · Amberlane · 346.00
- Daily Sales Report party 4 · Mateo Lind · Amberlane · 370.00

### Money · Amberlane

Table `b0013_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Money state** (`money_state`, select)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Daily Sales Report cash 1 · Clara Keller · Amberlane · 309.00
- Daily Sales Report cash 2 · Soren Lind · Amberlane · 333.00
- Daily Sales Report cash 3 · Petra Keller · Amberlane · 357.00
- Daily Sales Report cash 4 · Nolan Lind · Amberlane · 381.00

### Crew · London

Table `b0013_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Daily Sales Report crew 1 · Elena Keller Amberlane · Amberlane · 320.00
- Daily Sales Report crew 2 · Jonas Lind Amberlane · Amberlane · 344.00
- Daily Sales Report crew 3 · Ines Keller Amberlane · Amberlane · 368.00
- Daily Sales Report crew 4 · Hugo Lind Amberlane · Amberlane · 392.00

### Suppliers · Daily Sales Report

Table `b0013_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Daily Sales Report supply 1 · Greta Keller Amberlane · Amberlane · 331.00
- Daily Sales Report supply 2 · Luca Lind Amberlane · Amberlane · 355.00
- Daily Sales Report supply 3 · Freya Keller Amberlane · Amberlane · 379.00
- Daily Sales Report supply 4 · Mateo Lind Amberlane · Amberlane · 403.00

### Diary · Amberlane

Table `b0013_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Daily Sales Report diary 1 · Clara Keller Amberlane · Amberlane · 342.00
- Daily Sales Report diary 2 · Soren Lind Amberlane · Amberlane · 366.00
- Daily Sales Report diary 3 · Petra Keller Amberlane · Amberlane · 390.00
- Daily Sales Report diary 4 · Nolan Lind Amberlane · Amberlane · 414.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Amberlane Owner | admin@example.com | password | Every book, settings, and users |
| Elena Keller Amberlane | manager@daily-sales-report.test | password | Money, crew, and suppliers |
| Jonas Lind Amberlane | staff@daily-sales-report.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Daily Sales Report**. The first sample already there is “Daily Sales Report record 1 · Elena Keller · Amberlane”.
3. The lead checks **Money · Amberlane** and marks what was paid.
4. Crew changes go on **Crew · London**. Supplier changes go on **Suppliers · Daily Sales Report**.
5. The day closes with a line on **Diary · Amberlane**.
6. Settings is where the owner changes the logo, the United Kingdom tax, or the GBP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Amberlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Amberlane uses it for the desk assistant: draft a reply, summarize **Diary · Amberlane**, or turn a retail note into a customer message in the language of United Kingdom.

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

Amberlane uses it when a GBP document has to print in the script London actually uses. An invoice prefix `AMBE-0013`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Daily Sales Report stay readable in the local script. A post, a knowledge article, or a record title from **Daily Sales Report** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Amberlane in London
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in GBP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United Kingdom and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

