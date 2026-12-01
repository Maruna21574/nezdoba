# NEZDOBA – web riadenej výstavby

Viacstránkový web v PHP (HTML, SCSS, JS) pripravený na bežný webhosting s Apache + PHP 8.

## Štruktúra
- `index.php`, `sluzby.php`, `realizacie.php`, `cennik.php`, `o-nas.php`, `poradna.php`, `clanok.php`, `kontakt.php`
- `inc/` – konfigurácia (`config.php`), dáta (`data.php`, `articles.php`), šablóny (`header.php`, `footer.php`, `parts.php`), spracovanie formulárov
- `assets/scss/` – zdroje štýlov, skompilované do `assets/css/main.css`
- `assets/js/` – `main.js` a 3D scéna `build3d.js` (three.js v `assets/vendor/`)
- `data/` – chránený priečinok (logy dopytov, PDF checklist); musí byť zapisovateľný

## Úpravy štýlov
```
sass assets/scss/main.scss assets/css/main.css --style=compressed --no-source-map
```

## Pred nasadením
- v `inc/config.php` doplniť telefón a e-mail pre dopyty a upraviť koeficienty kalkulačky,
- v `inc/data.php` nahradiť ukážkové recenzie (`'demo' => false`),
- odkomentovať presmerovanie na HTTPS v `.htaccess`,
- skontrolovať texty článkov a zásady ochrany údajov.
