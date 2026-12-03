# Junipergate

Professional Integration at Junipergate is how a Taipei office opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Junipergate](docs/screenshots/dashboard.svg)

Professional Integration is the professional services desk Junipergate runs in Taipei, Taiwan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TWD. Tax is seeded as VAT at 5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Junipergate
- Admin at `/admin` with a dashboard that counts every book in TWD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `JUNI-0636`
- Three roles: owner, lead, and floor
- Sample rows that name Junipergate and are not the rows of another app
- Chat on the public site
- Taiwan profile: TWD, VAT 5%, timezone Asia/Taipei, locale zh_TW, address 736 Zhongxiao East Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Junipergate uses Professional Integration to keep the day's work in Taipei: the main record, the people who pay, the money in TWD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `JUNI-0636`

This copy is seeded for Taiwan (TWD, VAT 5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Junipergate only.

## Books

### Professional Integration

Table `b0636_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Fee** (`fee_amount`, decimal)
- **Window start** (`window_start`, datetime)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Professional Integration record 1 · Hana Suzuki Junipergate · Junipergate · 2524.00
- Professional Integration record 2 · Kenji Sato Junipergate · Junipergate · 2548.00
- Professional Integration record 3 · Mei Suzuki Junipergate · Junipergate · 2572.00
- Professional Integration record 4 · Sora Sato Junipergate · Junipergate · 2596.00

### Accounts · Professional Integration

Table `b0636_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Handler** (`handler_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Professional Integration party 1 · Minh Suzuki Junipergate · Junipergate · 2535.00
- Professional Integration party 2 · Aya Sato Junipergate · Junipergate · 2559.00
- Professional Integration party 3 · Wei Suzuki Junipergate · Junipergate · 2583.00
- Professional Integration party 4 · Haruto Sato Junipergate · Junipergate · 2607.00

### Money · Junipergate

Table `b0636_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Professional Integration cash 1 · Linh Suzuki Junipergate · Junipergate · 2546.00
- Professional Integration cash 2 · Jiwoo Sato Junipergate · Junipergate · 2570.00
- Professional Integration cash 3 · An Suzuki Junipergate · Junipergate · 2594.00
- Professional Integration cash 4 · Riku Sato Junipergate · Junipergate · 2618.00

### Crew · Taipei

Table `b0636_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Professional Integration crew 1 · Hana Suzuki Junipergate · Junipergate · 2557.00
- Professional Integration crew 2 · Kenji Sato Junipergate · Junipergate · 2581.00
- Professional Integration crew 3 · Mei Suzuki Junipergate · Junipergate · 2605.00
- Professional Integration crew 4 · Sora Sato Junipergate · Junipergate · 2629.00

### Suppliers · Professional Integration

Table `b0636_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Professional Integration supply 1 · Minh Suzuki Junipergate · Junipergate · 2568.00
- Professional Integration supply 2 · Aya Sato Junipergate · Junipergate · 2592.00
- Professional Integration supply 3 · Wei Suzuki Junipergate · Junipergate · 2616.00
- Professional Integration supply 4 · Haruto Sato Junipergate · Junipergate · 2640.00

### Diary · Junipergate

Table `b0636_diary`.

- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Professional Integration diary 1 · Linh Suzuki Junipergate · Junipergate · 2579.00
- Professional Integration diary 2 · Jiwoo Sato Junipergate · Junipergate · 2603.00
- Professional Integration diary 3 · An Suzuki Junipergate · Junipergate · 2627.00
- Professional Integration diary 4 · Riku Sato Junipergate · Junipergate · 2651.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Junipergate Owner | admin@example.com | password | Every book, settings, and users |
| Hana Suzuki Junipergate | manager@professional-integration.test | password | Money, crew, and suppliers |
| Kenji Sato Junipergate | staff@professional-integration.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional Integration**. The first sample already there is “Professional Integration record 1 · Hana Suzuki Junipergate · Junipergate”.
3. The lead checks **Money · Junipergate** and marks what was paid.
4. Crew changes go on **Crew · Taipei**. Supplier changes go on **Suppliers · Professional Integration**.
5. The day closes with a line on **Diary · Junipergate**.
6. Settings is where the owner changes the logo, the Taiwan tax, or the TWD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Junipergate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Junipergate uses it for the desk assistant: draft a reply, summarize **Diary · Junipergate**, or turn a professional services note into a customer message in the language of Taiwan.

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

Junipergate uses it when a TWD document has to print in the script Taipei actually uses. An invoice prefix `JUNI-0636`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional Integration stay readable in the local script. A post, a knowledge article, or a record title from **Professional Integration** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Junipergate in Taipei
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in TWD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Taiwan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

