# Atlasdesk

Shift Manager is the operating desk Atlasdesk uses in London for restaurant work: customers, stock, money, and the people on the kitchen.

![Dashboard of Atlasdesk](docs/screenshots/dashboard.svg)

Shift Manager is the restaurant desk Atlasdesk runs in London, United Kingdom. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GBP. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Atlasdesk
- Admin at `/admin` with a dashboard that counts every book in GBP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ATLA-0105`
- Three roles: owner, lead, and floor
- Sample rows that name Atlasdesk and are not the rows of another app
- Chat on the public site
- United Kingdom profile: GBP, VAT 20%, timezone Europe/London, locale en_GB, address 205 High Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Atlasdesk uses Shift Manager to keep the day's work in London: the main record, the people who pay, the money in GBP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ATLA-0105`

This copy is seeded for United Kingdom (GBP, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Atlasdesk only.

## Books

### Shift Manager

Table `b0105_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Priority** (`priority_band`, select)
- **Quantity** (`quantity_count`, int)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Shift Manager record 1 · Elena Silva Atlasdesk · Atlasdesk · 2035.00
- Shift Manager record 2 · Jonas Horvat Atlasdesk · Atlasdesk · 2059.00
- Shift Manager record 3 · Ines Silva Atlasdesk · Atlasdesk · 2083.00
- Shift Manager record 4 · Hugo Horvat Atlasdesk · Atlasdesk · 2107.00

### Accounts · Shift Manager

Table `b0105_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Guest note** (`guest_note`, text)
- **City** (`city_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Shift Manager party 1 · Greta Silva Atlasdesk · Atlasdesk · 2046.00
- Shift Manager party 2 · Luca Horvat Atlasdesk · Atlasdesk · 2070.00
- Shift Manager party 3 · Freya Silva Atlasdesk · Atlasdesk · 2094.00
- Shift Manager party 4 · Mateo Horvat Atlasdesk · Atlasdesk · 2118.00

### Money · Atlasdesk

Table `b0105_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Shift Manager cash 1 · Clara Silva Atlasdesk · Atlasdesk · 2057.00
- Shift Manager cash 2 · Soren Horvat Atlasdesk · Atlasdesk · 2081.00
- Shift Manager cash 3 · Petra Silva Atlasdesk · Atlasdesk · 2105.00
- Shift Manager cash 4 · Nolan Horvat Atlasdesk · Atlasdesk · 2129.00

### Crew · London

Table `b0105_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Shift Manager crew 1 · Elena Silva Atlasdesk · Atlasdesk · 2068.00
- Shift Manager crew 2 · Jonas Horvat Atlasdesk · Atlasdesk · 2092.00
- Shift Manager crew 3 · Ines Silva Atlasdesk · Atlasdesk · 2116.00
- Shift Manager crew 4 · Hugo Horvat Atlasdesk · Atlasdesk · 2140.00

### Suppliers · Shift Manager

Table `b0105_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Shift Manager supply 1 · Greta Silva Atlasdesk · Atlasdesk · 2079.00
- Shift Manager supply 2 · Luca Horvat Atlasdesk · Atlasdesk · 2103.00
- Shift Manager supply 3 · Freya Silva Atlasdesk · Atlasdesk · 2127.00
- Shift Manager supply 4 · Mateo Horvat Atlasdesk · Atlasdesk · 2151.00

### Diary · Atlasdesk

Table `b0105_diary`.

- **Entry** (`entry_title`, string)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Shift Manager diary 1 · Clara Silva Atlasdesk · Atlasdesk · 2090.00
- Shift Manager diary 2 · Soren Horvat Atlasdesk · Atlasdesk · 2114.00
- Shift Manager diary 3 · Petra Silva Atlasdesk · Atlasdesk · 2138.00
- Shift Manager diary 4 · Nolan Horvat Atlasdesk · Atlasdesk · 2162.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Atlasdesk Owner | admin@example.com | password | Every book, settings, and users |
| Elena Silva Atlasdesk | manager@shift-manager.test | password | Money, crew, and suppliers |
| Jonas Horvat Atlasdesk | staff@shift-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Shift Manager**. The first sample already there is “Shift Manager record 1 · Elena Silva Atlasdesk · Atlasdesk”.
3. The lead checks **Money · Atlasdesk** and marks what was paid.
4. Crew changes go on **Crew · London**. Supplier changes go on **Suppliers · Shift Manager**.
5. The day closes with a line on **Diary · Atlasdesk**.
6. Settings is where the owner changes the logo, the United Kingdom tax, or the GBP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Atlasdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Atlasdesk uses it for the desk assistant: draft a reply, summarize **Diary · Atlasdesk**, or turn a restaurant note into a customer message in the language of United Kingdom.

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

Atlasdesk uses it when a GBP document has to print in the script London actually uses. An invoice prefix `ATLA-0105`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Shift Manager stay readable in the local script. A post, a knowledge article, or a record title from **Shift Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Atlasdesk in London
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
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

