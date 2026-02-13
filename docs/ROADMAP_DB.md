# Note future integrazione DB

Versione attuale: nessun database, nessuna query.

## Evoluzione consigliata

1. Aggiungere `src/config/database.php` con DSN/credenziali.
2. Introdurre un layer minimale (`src/core/db.php`) con PDO e prepared statements.
3. Separare repository per dominio (`src/repository/...`) solo quando serve.
4. Mantenere invariati router/template per ridurre impatto su frontend.

## Principi

- Nessuna astrazione complessa prematura.
- Query parametrizzate obbligatorie.
- Migrazioni versionate (quando introdotte).
