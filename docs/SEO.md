# SEO per pagina

## Dati configurabili

Ogni route puo definire:

- `title`
- `description`
- `canonical` (opzionale, se assente usa `base_url + path`)
- `robots`
- `type` (`WebPage`, `AboutPage`, `ContactPage`, ...)

## Output automatico

`src/core/seo.php` genera:

- meta standard
- Open Graph base
- Twitter Card base
- JSON-LD globali: `WebSite`, `Organization`
- JSON-LD pagina specifica: `WebPage` (o tipo specificato)

## Best practice

- Evita title duplicati.
- Mantieni description sintetiche e specifiche.
- Usa canonical assoluti coerenti con host ufficiale.
- Per pagine non indicizzabili imposta `noindex,nofollow`.
