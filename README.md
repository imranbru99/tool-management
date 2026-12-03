# Cedarforge

Cedarforge keeps Tool Management on one screen so a manufacturing team in Rome can see jobs, stock, and cash together.

![Dashboard of Cedarforge](docs/screenshots/dashboard.svg)

Tool Management is the manufacturing desk Cedarforge runs in Rome, Italy. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 22%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Cedarforge
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CEDA-0203`
- Three roles: owner, lead, and floor
- Sample rows that name Cedarforge and are not the rows of another app
- Chat on the public site
- Italy profile: EUR, IVA 22%, timezone Europe/Rome, locale it_IT, address 303 Via del Corso
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Cedarforge uses Tool Management to keep the day's work in Rome: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CEDA-0203`

This copy is seeded for Italy (EUR, IVA 22%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Cedarforge only.

## Books

### Tool Management

Table `b0203_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Owner** (`owner_name`, string)
- **Quantity** (`quantity_count`, int)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Tool Management record 1 · Elena Keller Cedarforge · Cedarforge · 3897.00
- Tool Management record 2 · Jonas Lind Cedarforge · Cedarforge · 3921.00
- Tool Management record 3 · Ines Keller Cedarforge · Cedarforge · 3945.00
- Tool Management record 4 · Hugo Lind Cedarforge · Cedarforge · 3969.00

### Accounts · Tool Management

Table `b0203_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Opened** (`opened_on`, date)
- **Location** (`location_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Tool Management party 1 · Greta Keller Cedarforge · Cedarforge · 3908.00
- Tool Management party 2 · Luca Lind Cedarforge · Cedarforge · 3932.00
- Tool Management party 3 · Freya Keller Cedarforge · Cedarforge · 3956.00
- Tool Management party 4 · Mateo Lind Cedarforge · Cedarforge · 3980.00

### Money · Cedarforge

Table `b0203_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Tool Management cash 1 · Clara Keller Cedarforge · Cedarforge · 3919.00
- Tool Management cash 2 · Soren Lind Cedarforge · Cedarforge · 3943.00
- Tool Management cash 3 · Petra Keller Cedarforge · Cedarforge · 3967.00
- Tool Management cash 4 · Nolan Lind Cedarforge · Cedarforge · 3991.00

### Crew · Rome

Table `b0203_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)

Sample rows already loaded:

- Tool Management crew 1 · Elena Keller Cedarforge · Cedarforge · 3930.00
- Tool Management crew 2 · Jonas Lind Cedarforge · Cedarforge · 3954.00
- Tool Management crew 3 · Ines Keller Cedarforge · Cedarforge · 3978.00
- Tool Management crew 4 · Hugo Lind Cedarforge · Cedarforge · 4002.00

### Suppliers · Tool Management

Table `b0203_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Tool Management supply 1 · Greta Keller Cedarforge · Cedarforge · 3941.00
- Tool Management supply 2 · Luca Lind Cedarforge · Cedarforge · 3965.00
- Tool Management supply 3 · Freya Keller Cedarforge · Cedarforge · 3989.00
- Tool Management supply 4 · Mateo Lind Cedarforge · Cedarforge · 4013.00

### Diary · Cedarforge

Table `b0203_diary`.

- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Tool Management diary 1 · Clara Keller Cedarforge · Cedarforge · 3952.00
- Tool Management diary 2 · Soren Lind Cedarforge · Cedarforge · 3976.00
- Tool Management diary 3 · Petra Keller Cedarforge · Cedarforge · 4000.00
- Tool Management diary 4 · Nolan Lind Cedarforge · Cedarforge · 4024.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Cedarforge Owner | admin@example.com | password | Every book, settings, and users |
| Elena Keller Cedarforge | manager@tool-management.test | password | Money, crew, and suppliers |
| Jonas Lind Cedarforge | staff@tool-management.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Tool Management**. The first sample already there is “Tool Management record 1 · Elena Keller Cedarforge · Cedarforge”.
3. The lead checks **Money · Cedarforge** and marks what was paid.
4. Crew changes go on **Crew · Rome**. Supplier changes go on **Suppliers · Tool Management**.
5. The day closes with a line on **Diary · Cedarforge**.
6. Settings is where the owner changes the logo, the Italy tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Cedarforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Cedarforge uses it for the desk assistant: draft a reply, summarize **Diary · Cedarforge**, or turn a manufacturing note into a customer message in the language of Italy.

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

Cedarforge uses it when a EUR document has to print in the script Rome actually uses. An invoice prefix `CEDA-0203`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Tool Management stay readable in the local script. A post, a knowledge article, or a record title from **Tool Management** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Cedarforge in Rome
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Italy and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

