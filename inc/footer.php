</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <img src="<?= e(slot('logo', 'assets/img/nezdoba-logo.png')) ?>" alt="NEZDOBA" width="140" height="88" loading="lazy">
            <p><?= e(t('global.footer.about', 'Riadená výstavba a koordinácia stavieb. Od predstavy až po realizáciu.')) ?></p>
            <p class="footer-areas"><?= e(t('global.footer.areas_label', 'Pôsobíme v oblastiach:')) ?> <?= e(implode(', ', seo_areas())) ?></p>
        </div>
        <div>
            <h4><?= e(t('global.footer.h_nav', 'Navigácia')) ?></h4>
            <ul>
                <?php foreach ($NAV as $href => $label): ?>
                    <li><a href="<?= e($href) ?>"><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h4><?= e(t('global.footer.h_contact', 'Kontakt')) ?></h4>
            <ul class="footer-contact">
                <li><?= icon('mail') ?><a href="mailto:<?= e($CONTACT['email']) ?>"><?= e($CONTACT['email']) ?></a></li>
                <?php if ($CONTACT['phone']): ?>
                    <li><?= icon('phone') ?><a href="tel:<?= e(preg_replace('/\s+/', '', $CONTACT['phone'])) ?>"><?= e($CONTACT['phone']) ?></a></li>
                <?php endif; ?>
                <li><?= icon('pin') ?><span><?= e($CONTACT['region']) ?></span></li>
            </ul>
            <p class="footer-company"><?= e($CONTACT['company']) ?><br>IČO: <?= e($CONTACT['ico']) ?></p>
        </div>
        <div>
            <h4><?= e(t('global.footer.h_scope', 'Rozsah služieb')) ?></h4>
            <p class="footer-note"><?= e(t('global.footer.scope', 'Zabezpečujeme riadenie procesu výstavby, nie výkon odborných činností vyhradených autorizovaným osobám alebo zákonnému stavebnému dozoru.')) ?></p>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© <?= date('Y') ?> <?= e($CONTACT['company']) ?>. <?= e(t('global.footer.rights', 'Všetky práva vyhradené.')) ?></span>
        <a href="ochrana-osobnych-udajov.php"><?= e(t('global.footer.privacy', 'Ochrana osobných údajov')) ?></a>
        <a href="cookies.php"><?= e(t('global.footer.cookies', 'Cookies')) ?></a>
        <a href="#top"><?= e(t('global.footer.top', 'Späť na začiatok ↑')) ?></a>
    </div>
</footer>

<div class="progress" id="progress"></div>
<a class="sticky-cta" href="kontakt.php#formular"><?= e(t('global.sticky.cta', 'Rezervovať nezáväzný call')) ?> <?= icon('arrow') ?></a>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Galéria" hidden>
    <button class="lb-close" data-lb="close" aria-label="Zavrieť"><?= icon('close') ?></button>
    <button class="lb-nav lb-prev" data-lb="prev" aria-label="Predchádzajúca">‹</button>
    <figure class="lb-figure">
        <img src="" alt="" id="lbImg">
        <figcaption><strong id="lbTitle"></strong><span id="lbText"></span><em id="lbCount"></em></figcaption>
    </figure>
    <button class="lb-nav lb-next" data-lb="next" aria-label="Nasledujúca">›</button>
</div>

<script>window.NEZDOBA_CALC = <?= json_encode($CALC, JSON_UNESCAPED_UNICODE) ?>;</script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
