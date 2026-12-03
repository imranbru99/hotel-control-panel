# Elmmill

Open Elmmill when the hotel in Casablanca needs Hotel Control Panel handled beside payroll, vendors, and the week's cash.

![Dashboard of Elmmill](docs/screenshots/dashboard.svg)

Hotel Control Panel is the hospitality desk Elmmill runs in Casablanca, Morocco. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MAD. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Elmmill
- Admin at `/admin` with a dashboard that counts every book in MAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ELMM-0581`
- Three roles: owner, lead, and floor
- Sample rows that name Elmmill and are not the rows of another app
- Chat on the public site
- Morocco profile: MAD, VAT 20%, timezone Africa/Casablanca, locale fr_MA, address 681 Boulevard Zerktouni
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Elmmill uses Hotel Control Panel to keep the day's work in Casablanca: the main record, the people who pay, the money in MAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ELMM-0581`

This copy is seeded for Morocco (MAD, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Elmmill only.

## Books

### Hotel Control Panel

Table `b0581_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Checked in** (`checked_in`, bool)
- **Channel** (`channel_name`, string)
- **Approved** (`approved_flag`, bool)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Hotel Control Panel record 1 · Amara Okeke Elmmill · Elmmill · 1479.00
- Hotel Control Panel record 2 · Chika Mwangi Elmmill · Elmmill · 1503.00
- Hotel Control Panel record 3 · Kwame Okeke Elmmill · Elmmill · 1527.00
- Hotel Control Panel record 4 · Amina Mwangi Elmmill · Elmmill · 1551.00

### Accounts · Hotel Control Panel

Table `b0581_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Channel** (`channel_name`, string)
- **Amount** (`money_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Hotel Control Panel party 1 · Jelani Okeke Elmmill · Elmmill · 1490.00
- Hotel Control Panel party 2 · Zuri Mwangi Elmmill · Elmmill · 1514.00
- Hotel Control Panel party 3 · Kofi Okeke Elmmill · Elmmill · 1538.00
- Hotel Control Panel party 4 · Ayo Mwangi Elmmill · Elmmill · 1562.00

### Money · Elmmill

Table `b0581_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Hotel Control Panel cash 1 · Imani Okeke Elmmill · Elmmill · 1501.00
- Hotel Control Panel cash 2 · Thabo Mwangi Elmmill · Elmmill · 1525.00
- Hotel Control Panel cash 3 · Nia Okeke Elmmill · Elmmill · 1549.00
- Hotel Control Panel cash 4 · Sefu Mwangi Elmmill · Elmmill · 1573.00

### Crew · Casablanca

Table `b0581_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Hotel Control Panel crew 1 · Amara Okeke Elmmill · Elmmill · 1512.00
- Hotel Control Panel crew 2 · Chika Mwangi Elmmill · Elmmill · 1536.00
- Hotel Control Panel crew 3 · Kwame Okeke Elmmill · Elmmill · 1560.00
- Hotel Control Panel crew 4 · Amina Mwangi Elmmill · Elmmill · 1584.00

### Suppliers · Hotel Control Panel

Table `b0581_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Hotel Control Panel supply 1 · Jelani Okeke Elmmill · Elmmill · 1523.00
- Hotel Control Panel supply 2 · Zuri Mwangi Elmmill · Elmmill · 1547.00
- Hotel Control Panel supply 3 · Kofi Okeke Elmmill · Elmmill · 1571.00
- Hotel Control Panel supply 4 · Ayo Mwangi Elmmill · Elmmill · 1595.00

### Diary · Elmmill

Table `b0581_diary`.

- **Entry** (`entry_title`, string)
- **Location** (`location_name`, string)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Hotel Control Panel diary 1 · Imani Okeke Elmmill · Elmmill · 1534.00
- Hotel Control Panel diary 2 · Thabo Mwangi Elmmill · Elmmill · 1558.00
- Hotel Control Panel diary 3 · Nia Okeke Elmmill · Elmmill · 1582.00
- Hotel Control Panel diary 4 · Sefu Mwangi Elmmill · Elmmill · 1606.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Elmmill Owner | admin@example.com | password | Every book, settings, and users |
| Amara Okeke Elmmill | manager@hotel-control-panel.test | password | Money, crew, and suppliers |
| Chika Mwangi Elmmill | staff@hotel-control-panel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Hotel Control Panel**. The first sample already there is “Hotel Control Panel record 1 · Amara Okeke Elmmill · Elmmill”.
3. The lead checks **Money · Elmmill** and marks what was paid.
4. Crew changes go on **Crew · Casablanca**. Supplier changes go on **Suppliers · Hotel Control Panel**.
5. The day closes with a line on **Diary · Elmmill**.
6. Settings is where the owner changes the logo, the Morocco tax, or the MAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Elmmill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Elmmill uses it for the desk assistant: draft a reply, summarize **Diary · Elmmill**, or turn a hospitality note into a customer message in the language of Morocco.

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

Elmmill uses it when a MAD document has to print in the script Casablanca actually uses. An invoice prefix `ELMM-0581`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Hotel Control Panel stay readable in the local script. A post, a knowledge article, or a record title from **Hotel Control Panel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Elmmill in Casablanca
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in MAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Morocco and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

