# Summitroom

For education in Taipei, Summitroom uses School Compliance instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Summitroom](docs/screenshots/dashboard.svg)

School Compliance is the education desk Summitroom runs in Taipei, Taiwan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TWD. Tax is seeded as VAT at 5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Summitroom
- Admin at `/admin` with a dashboard that counts every book in TWD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SUMM-0360`
- Three roles: owner, lead, and floor
- Sample rows that name Summitroom and are not the rows of another app
- Chat on the public site
- Taiwan profile: TWD, VAT 5%, timezone Asia/Taipei, locale zh_TW, address 460 Zhongxiao East Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Summitroom uses School Compliance to keep the day's work in Taipei: the main record, the people who pay, the money in TWD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SUMM-0360`

This copy is seeded for Taiwan (TWD, VAT 5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Summitroom only.

## Books

### School Compliance

Table `b0360_record`.

- **Control** (`control_name`, string)
- **Rule reference** (`rule_ref`, string)
- **Next due** (`next_due`, date)
- **Passed** (`passed_check`, bool)
- **Quantity** (`quantity_count`, int)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- School Compliance record 1 · Hana Pham Summitroom · Summitroom · 2080.00
- School Compliance record 2 · Kenji Tan Summitroom · Summitroom · 2104.00
- School Compliance record 3 · Mei Pham Summitroom · Summitroom · 2128.00
- School Compliance record 4 · Sora Tan Summitroom · Summitroom · 2152.00

### Accounts · School Compliance

Table `b0360_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Enrolled** (`enrolled_on`, date)
- **Due** (`due_on`, date)
- **Source** (`source_name`, string)

Sample rows already loaded:

- School Compliance party 1 · Minh Pham Summitroom · Summitroom · 2091.00
- School Compliance party 2 · Aya Tan Summitroom · Summitroom · 2115.00
- School Compliance party 3 · Wei Pham Summitroom · Summitroom · 2139.00
- School Compliance party 4 · Haruto Tan Summitroom · Summitroom · 2163.00

### Money · Summitroom

Table `b0360_cash`.

- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- School Compliance cash 1 · Linh Pham Summitroom · Summitroom · 2102.00
- School Compliance cash 2 · Jiwoo Tan Summitroom · Summitroom · 2126.00
- School Compliance cash 3 · An Pham Summitroom · Summitroom · 2150.00
- School Compliance cash 4 · Riku Tan Summitroom · Summitroom · 2174.00

### Crew · Taipei

Table `b0360_crew`.

- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- School Compliance crew 1 · Hana Pham Summitroom · Summitroom · 2113.00
- School Compliance crew 2 · Kenji Tan Summitroom · Summitroom · 2137.00
- School Compliance crew 3 · Mei Pham Summitroom · Summitroom · 2161.00
- School Compliance crew 4 · Sora Tan Summitroom · Summitroom · 2185.00

### Suppliers · School Compliance

Table `b0360_supply`.

- **Supplier contact** (`contact_name`, string)
- **Tax number** (`tax_number`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- School Compliance supply 1 · Minh Pham Summitroom · Summitroom · 2124.00
- School Compliance supply 2 · Aya Tan Summitroom · Summitroom · 2148.00
- School Compliance supply 3 · Wei Pham Summitroom · Summitroom · 2172.00
- School Compliance supply 4 · Haruto Tan Summitroom · Summitroom · 2196.00

### Diary · Summitroom

Table `b0360_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- School Compliance diary 1 · Linh Pham Summitroom · Summitroom · 2135.00
- School Compliance diary 2 · Jiwoo Tan Summitroom · Summitroom · 2159.00
- School Compliance diary 3 · An Pham Summitroom · Summitroom · 2183.00
- School Compliance diary 4 · Riku Tan Summitroom · Summitroom · 2207.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Summitroom Owner | admin@example.com | password | Every book, settings, and users |
| Hana Pham Summitroom | manager@school-compliance.test | password | Money, crew, and suppliers |
| Kenji Tan Summitroom | staff@school-compliance.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **School Compliance**. The first sample already there is “School Compliance record 1 · Hana Pham Summitroom · Summitroom”.
3. The lead checks **Money · Summitroom** and marks what was paid.
4. Crew changes go on **Crew · Taipei**. Supplier changes go on **Suppliers · School Compliance**.
5. The day closes with a line on **Diary · Summitroom**.
6. Settings is where the owner changes the logo, the Taiwan tax, or the TWD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Summitroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Summitroom uses it for the desk assistant: draft a reply, summarize **Diary · Summitroom**, or turn a education note into a customer message in the language of Taiwan.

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

Summitroom uses it when a TWD document has to print in the script Taipei actually uses. An invoice prefix `SUMM-0360`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for School Compliance stay readable in the local script. A post, a knowledge article, or a record title from **School Compliance** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Summitroom in Taipei
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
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

