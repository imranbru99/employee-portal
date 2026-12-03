# Civicwest

Civicwest in Mumbai: For local business in Mumbai, Civicwest uses Employee Portal instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Civicwest](docs/screenshots/dashboard.svg)

Employee Portal is the local business desk Civicwest runs in Mumbai, India. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in INR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Civicwest
- Admin at `/admin` with a dashboard that counts every book in INR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CIVI-0968`
- Three roles: owner, lead, and floor
- Sample rows that name Civicwest and are not the rows of another app
- Chat on the public site
- India profile: INR, GST 18%, timezone Asia/Kolkata, locale en_IN, address 1068 Linking Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Civicwest uses Employee Portal to keep the day's work in Mumbai: the main record, the people who pay, the money in INR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CIVI-0968`

This copy is seeded for India (INR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Civicwest only.

## Books

### Employee Portal

Table `b0968_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Reference** (`reference_code`, string)
- **Window end** (`window_end`, datetime)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Employee Portal record 1 · Amina Ahmed Civicwest · Civicwest · 4032.00
- Employee Portal record 2 · Yusuf Chowdhury Civicwest · Civicwest · 4056.00
- Employee Portal record 3 · Noor Ahmed Civicwest · Civicwest · 4080.00
- Employee Portal record 4 · Farid Chowdhury Civicwest · Civicwest · 4104.00

### Accounts · Employee Portal

Table `b0968_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Channel** (`channel_name`, string)
- **Window start** (`window_start`, datetime)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Employee Portal party 1 · Hana Ahmed Civicwest · Civicwest · 4043.00
- Employee Portal party 2 · Imran Chowdhury Civicwest · Civicwest · 4067.00
- Employee Portal party 3 · Sadia Ahmed Civicwest · Civicwest · 4091.00
- Employee Portal party 4 · Rahim Chowdhury Civicwest · Civicwest · 4115.00

### Money · Civicwest

Table `b0968_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Employee Portal cash 1 · Lamia Ahmed Civicwest · Civicwest · 4054.00
- Employee Portal cash 2 · Kabir Chowdhury Civicwest · Civicwest · 4078.00
- Employee Portal cash 3 · Nusrat Ahmed Civicwest · Civicwest · 4102.00
- Employee Portal cash 4 · Tariq Chowdhury Civicwest · Civicwest · 4126.00

### Crew · Mumbai

Table `b0968_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Employee Portal crew 1 · Amina Ahmed Civicwest · Civicwest · 4065.00
- Employee Portal crew 2 · Yusuf Chowdhury Civicwest · Civicwest · 4089.00
- Employee Portal crew 3 · Noor Ahmed Civicwest · Civicwest · 4113.00
- Employee Portal crew 4 · Farid Chowdhury Civicwest · Civicwest · 4137.00

### Suppliers · Employee Portal

Table `b0968_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Employee Portal supply 1 · Hana Ahmed Civicwest · Civicwest · 4076.00
- Employee Portal supply 2 · Imran Chowdhury Civicwest · Civicwest · 4100.00
- Employee Portal supply 3 · Sadia Ahmed Civicwest · Civicwest · 4124.00
- Employee Portal supply 4 · Rahim Chowdhury Civicwest · Civicwest · 4148.00

### Diary · Civicwest

Table `b0968_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Employee Portal diary 1 · Lamia Ahmed Civicwest · Civicwest · 4087.00
- Employee Portal diary 2 · Kabir Chowdhury Civicwest · Civicwest · 4111.00
- Employee Portal diary 3 · Nusrat Ahmed Civicwest · Civicwest · 4135.00
- Employee Portal diary 4 · Tariq Chowdhury Civicwest · Civicwest · 4159.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Civicwest Owner | admin@example.com | password | Every book, settings, and users |
| Amina Ahmed Civicwest | manager@employee-portal.test | password | Money, crew, and suppliers |
| Yusuf Chowdhury Civicwest | staff@employee-portal.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Employee Portal**. The first sample already there is “Employee Portal record 1 · Amina Ahmed Civicwest · Civicwest”.
3. The lead checks **Money · Civicwest** and marks what was paid.
4. Crew changes go on **Crew · Mumbai**. Supplier changes go on **Suppliers · Employee Portal**.
5. The day closes with a line on **Diary · Civicwest**.
6. Settings is where the owner changes the logo, the India tax, or the INR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Civicwest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Civicwest uses it for the desk assistant: draft a reply, summarize **Diary · Civicwest**, or turn a local business note into a customer message in the language of India.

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

Civicwest uses it when a INR document has to print in the script Mumbai actually uses. An invoice prefix `CIVI-0968`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Employee Portal stay readable in the local script. A post, a knowledge article, or a record title from **Employee Portal** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Civicwest in Mumbai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in INR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for India and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

