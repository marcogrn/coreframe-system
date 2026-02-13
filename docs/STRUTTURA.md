# Struttura progetto

## Obiettivo

Separare chiaramente configurazione, core applicativo e template per mantenere la blueprint semplice da clonare.

## Cartelle principali

- `public/`: unico punto di ingresso HTTP pubblico.
- `src/config/`: configurazioni globali (brand, menu, SEO default, mail, reCAPTCHA, route).
- `src/core/`: funzioni core minimali (routing, sicurezza, SEO, rendering, helper).
- `src/templates/`: layout condiviso + pagine.
- `src/assets/`: sorgenti SCSS/JS.
- `tools/`: script build.
- `docs/`: documentazione operativa.

## Nota sicurezza

Nessun file in `src/` deve essere esposto direttamente in produzione.
