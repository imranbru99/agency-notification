# Velvetfield

Velvetfield in Amsterdam: For professional services in Amsterdam, Velvetfield uses Agency Notification instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Velvetfield](docs/screenshots/dashboard.svg)

Agency Notification is the professional services desk Velvetfield runs in Amsterdam, Netherlands. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as BTW at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Velvetfield
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VELV-0664`
- Three roles: owner, lead, and floor
- Sample rows that name Velvetfield and are not the rows of another app
- Chat on the public site
- Netherlands profile: EUR, BTW 21%, timezone Europe/Amsterdam, locale nl_NL, address 764 Damrak
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Velvetfield uses Agency Notification to keep the day's work in Amsterdam: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, BTW, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VELV-0664`

This copy is seeded for Netherlands (EUR, BTW 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Velvetfield only.

## Books

### Agency Notification

Table `b0664_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Matter note** (`matter_note`, text)
- **Location** (`location_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Agency Notification record 1 · Elena Moreau Velvetfield · Velvetfield · 3056.00
- Agency Notification record 2 · Jonas Costa Velvetfield · Velvetfield · 3080.00
- Agency Notification record 3 · Ines Moreau Velvetfield · Velvetfield · 3104.00
- Agency Notification record 4 · Hugo Costa Velvetfield · Velvetfield · 3128.00

### Accounts · Agency Notification

Table `b0664_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Priority** (`priority_band`, select)
- **Window end** (`window_end`, datetime)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Agency Notification party 1 · Greta Moreau Velvetfield · Velvetfield · 3067.00
- Agency Notification party 2 · Luca Costa Velvetfield · Velvetfield · 3091.00
- Agency Notification party 3 · Freya Moreau Velvetfield · Velvetfield · 3115.00
- Agency Notification party 4 · Mateo Costa Velvetfield · Velvetfield · 3139.00

### Money · Velvetfield

Table `b0664_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Agency Notification cash 1 · Clara Moreau Velvetfield · Velvetfield · 3078.00
- Agency Notification cash 2 · Soren Costa Velvetfield · Velvetfield · 3102.00
- Agency Notification cash 3 · Petra Moreau Velvetfield · Velvetfield · 3126.00
- Agency Notification cash 4 · Nolan Costa Velvetfield · Velvetfield · 3150.00

### Crew · Amsterdam

Table `b0664_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Agency Notification crew 1 · Elena Moreau Velvetfield · Velvetfield · 3089.00
- Agency Notification crew 2 · Jonas Costa Velvetfield · Velvetfield · 3113.00
- Agency Notification crew 3 · Ines Moreau Velvetfield · Velvetfield · 3137.00
- Agency Notification crew 4 · Hugo Costa Velvetfield · Velvetfield · 3161.00

### Suppliers · Agency Notification

Table `b0664_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Agency Notification supply 1 · Greta Moreau Velvetfield · Velvetfield · 3100.00
- Agency Notification supply 2 · Luca Costa Velvetfield · Velvetfield · 3124.00
- Agency Notification supply 3 · Freya Moreau Velvetfield · Velvetfield · 3148.00
- Agency Notification supply 4 · Mateo Costa Velvetfield · Velvetfield · 3172.00

### Diary · Velvetfield

Table `b0664_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Agency Notification diary 1 · Clara Moreau Velvetfield · Velvetfield · 3111.00
- Agency Notification diary 2 · Soren Costa Velvetfield · Velvetfield · 3135.00
- Agency Notification diary 3 · Petra Moreau Velvetfield · Velvetfield · 3159.00
- Agency Notification diary 4 · Nolan Costa Velvetfield · Velvetfield · 3183.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Velvetfield Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Velvetfield | manager@agency-notification.test | password | Money, crew, and suppliers |
| Jonas Costa Velvetfield | staff@agency-notification.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Agency Notification**. The first sample already there is “Agency Notification record 1 · Elena Moreau Velvetfield · Velvetfield”.
3. The lead checks **Money · Velvetfield** and marks what was paid.
4. Crew changes go on **Crew · Amsterdam**. Supplier changes go on **Suppliers · Agency Notification**.
5. The day closes with a line on **Diary · Velvetfield**.
6. Settings is where the owner changes the logo, the Netherlands tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Velvetfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Velvetfield uses it for the desk assistant: draft a reply, summarize **Diary · Velvetfield**, or turn a professional services note into a customer message in the language of Netherlands.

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

Velvetfield uses it when a EUR document has to print in the script Amsterdam actually uses. An invoice prefix `VELV-0664`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Agency Notification stay readable in the local script. A post, a knowledge article, or a record title from **Agency Notification** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Velvetfield in Amsterdam
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Netherlands and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

