# CoreFrame System

Blueprint minimale per siti vetrina/portfolio in **PHP 8.3+**, senza framework PHP.

## Caratteristiche

- Routing pulito con front controller
- Include modulari (`head`, `header`, `navbar`, `footer`, `scripts`)
- SEO completo per pagina (meta + Open Graph + Twitter)
- JSON-LD globale (`WebSite`, `Organization`) + pagina (`WebPage`/`AboutPage`/`ContactPage`)
- Form contatti sicuro con:
  - validazione server-side
  - sanitizzazione input
  - protezione CSRF
  - honeypot
  - rate limiting base via sessione
  - integrazione reCAPTCHA (v2/v3)
- Asset minimali e minificati in `public/assets`
- Hardening/performance Apache in `.htaccess`

## Struttura

```text
Core Frame System/
  public/
    index.php
    assets/
      css/app.min.css
      js/app.min.js
    robots.txt
    humans.txt
    llm.txt
  src/
    assets/
      scss/app.scss
      js/app.js
    config/
      app.php
      recaptcha.php
      mail.php
      routes.php
    core/
      helpers.php
      router.php
      security.php
      seo.php
      response.php
      mailer.php
    templates/
      layout/
        head.php
        header.php
        navbar.php
        footer.php
        scripts.php
      pages/
        home.php
        about.php
        contact.php
  tools/
    build-assets.sh
  docs/
    STRUTTURA.md
    ROUTING_TEMPLATE.md
    SEO.md
    CONFIGURAZIONE.md
    BUILD_DEPLOY.md
    ROADMAP_DB.md
  .htaccess
  README.md
```

## Quickstart

1. Usa PHP `8.3+`.
2. Configura Apache con `DocumentRoot` puntato alla root del progetto (la rewrite invia tutto a `/public`) oppure direttamente su `/public` adattando le rewrite.
3. Personalizza:
   - `src/config/app.php`
   - `src/config/mail.php`
   - `src/config/recaptcha.php`
   - imposta `base_path` in `src/config/app.php`:
     - `''` se in root dominio
     - `'/coreframe-system'` se in sottocartella
4. Avvia in locale:

```bash
php -S localhost:8000 -t public
```

5. Apri:
   - `/`
   - `/about`
   - `/contatti`

## Routing lingua

La route canonical dei contatti e **`/contatti`** (italiano). E presente un alias `/contact` che fa redirect 301 verso `/contatti`.

## Build asset

```bash
./tools/build-assets.sh
```

Output:

- `public/assets/css/app.min.css`
- `public/assets/js/app.min.js`

## Documentazione estesa

- `/docs/STRUTTURA.md`
- `/docs/ROUTING_TEMPLATE.md`
- `/docs/SEO.md`
- `/docs/CONFIGURAZIONE.md`
- `/docs/BUILD_DEPLOY.md`
- `/docs/ROADMAP_DB.md`
