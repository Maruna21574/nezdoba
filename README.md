# NEZDOBA – web riadenej výstavby

Viacstránkový web v PHP (HTML, SCSS, JS) pripravený na bežný webhosting s Apache + PHP 8.

## Štruktúra
- `index.php`, `sluzby.php`, `realizacie.php`, `cennik.php`, `o-nas.php`, `poradna.php`, `clanok.php`, `kontakt.php`
- `inc/` – konfigurácia (`config.php`), dáta (`data.php`, `articles.php`), šablóny (`header.php`, `footer.php`, `parts.php`), spracovanie formulárov
- `assets/scss/` – zdroje štýlov, skompilované do `assets/css/main.css`
- `assets/js/` – `main.js` a 3D scéna `build3d.js` (three.js v `assets/vendor/`)
- `data/` – chránený priečinok (logy dopytov a odberateľov, PDF checklist, obsah z adminu); musí byť zapisovateľný
- `admin/` – administrácia webu (pozri nižšie), `tools/` – pomocné skripty pre príkazový riadok

## Úpravy štýlov
```
sass assets/scss/main.scss assets/css/main.css --style=compressed --no-source-map
```

## Pred nasadením
- v `inc/config.php` doplniť telefón a e-mail pre dopyty a upraviť koeficienty kalkulačky,
- v `inc/data.php` nahradiť ukážkové recenzie (`'demo' => false`),
- odkomentovať presmerovanie na HTTPS v `.htaccess`,
- skontrolovať texty článkov a zásady ochrany údajov.

## Administrácia (`/admin/`)
Klient si cez admin upravuje texty, fotky, videá, služby, recenzie, FAQ, články, kontakt, kalkulačku a vidí odberateľov (newsletter) a dopyty z formulára.

- **Adresa:** `https://<doména>/admin/`
- **Prihlasovacie údaje** sú v `data/admin.json` (heslo ako hash, súbor **nie je v gite**). Na novom serveri ich vytvorte:
  `php tools/set-admin.php <meno> <heslo>` (aspoň 10 znakov) – alebo skopírujte `data/admin.json` z existujúcej inštalácie. Heslo si klient zmení v admine (Nastavenia → Prihlasovacie údaje).
- **Kam sa ukladá obsah:** `data/content.json` (upravené texty a zoznamy), nahraté fotky `assets/img/up-*`, videá `assets/video/up-*`. Všetko je v `.gitignore`, aby `git pull` na serveri neprepísal klientove zmeny. **Zálohujte priečinky `data/` a `assets/`.**
- Čo v `content.json` nie je, preberá sa z pôvodných hodnôt v kóde (`inc/data.php`, `inc/articles.php`, `inc/config.php` a texty v šablónach).
- **Nové texty v šablónach:** stačí text zabaliť `<?= e(t('stranka.sekcia.kluc', 'Pôvodný text')) ?>` – admin si ho nájde sám (`th()` = text so zvýraznením `*slovo*`, `timg()` = obrázok).
- Priečinky `data/`, `assets/img/`, `assets/video/` musia byť zapisovateľné pre PHP. Limit nahrávania (`upload_max_filesize`, `post_max_size`) určuje hosting – admin ho zobrazuje pri videách.
- Zabezpečenie: relácia s `HttpOnly`/`SameSite=Strict`, CSRF token vo všetkých formulároch, zámok na 15 min po 5 zlých prihláseniach, kontrola typu a prekódovanie nahraných obrázkov, očistenie HTML v článkoch. `data/` je chránený cez `.htaccess` (Apache); na nginx treba prístup do `data/` zakázať v konfigurácii.

## E-maily
- Admin → **E-maily a odosielanie**: ukážky všetkých správ, nastavenie odosielania (SMTP alebo PHP `mail()`), testovací e-mail a chybový log.
- Posielajú sa: dopyt majiteľovi (s tlačidlami Odpovedať/Zavolať), automatická odpoveď zákazníkovi, e-mail s odkazom na checklist (podpísaný odkaz platný 30 dní) a upozornenie majiteľovi na nového odberateľa. Texty správ sa upravujú v admine (Texty → E-maily).
- **Odporúčané:** nastaviť SMTP schránku z hostingu (napr. `info@doména`) a v DNS mať SPF a DKIM, inak správy končia v spame. Nastavenia sú v `data/mail.json` (nie je v gite).
- Odhlásenie z newslettra: `/unsubscribe.php` (odkaz je v každom e-maile). Tajný kľúč na podpisy je v `data/secret.key` (vzniká sám, nie je v gite).
- Ak odoslanie zlyhá, formulár návštevníkovi stále potvrdí odoslanie a dopyt ostane v logu (admin → Dopyty).

## Písma a chybová stránka
- Písma Manrope a Sora sú v `assets/fonts/` (bez Google Fonts – rýchlejšie a bez GDPR problému).
- Vlastná stránka 404 je `404.php` (nastavená v `.htaccess`).
