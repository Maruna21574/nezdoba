(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  /* potvrdenie nebezpečných akcií (formulár alebo tlačidlo) */
  document.addEventListener('submit', (ev) => {
    const msg = (ev.submitter && ev.submitter.dataset.confirm) || ev.target.dataset.confirm;
    if (msg && !window.confirm(msg)) { ev.preventDefault(); return; }
    // ochrana pred dvojitým odoslaním (po tom, čo prehliadač zozbiera údaje formulára)
    setTimeout(() => $$('button[type=submit], button:not([type])', ev.target).forEach(b => { if (!b.closest('.item__tools')) b.classList.add('is-busy'); }), 0);
  });

  /* upozornenie pri odchode s neuloženými zmenami */
  let dirty = false, submitting = false;
  const markDirty = (ev) => { if (ev.target.closest('[data-listform]')) dirty = true; };
  document.addEventListener('input', markDirty);
  document.addEventListener('change', markDirty);
  document.addEventListener('submit', (ev) => { if (!ev.defaultPrevented) submitting = true; });
  window.addEventListener('beforeunload', (ev) => { if (dirty && !submitting) { ev.preventDefault(); ev.returnValue = ''; } });

  /* zoznamy položiek */
  const renumber = (wrap) => $$('[data-item]', wrap).forEach((it, i) => { const n = $('[data-no]', it); if (n) n.textContent = (i + 1) + '.'; });

  $$('[data-listform]').forEach((form) => {
    const wrap = $('[data-items]', form);
    if (!wrap) return;
    const items = () => $$('[data-item]', wrap);
    if (items().length > 3) items().forEach(it => it.classList.add('is-collapsed'));

    // chybné povinné pole v zbalenej položke – rozbaliť, nech sa dá opraviť
    form.addEventListener('invalid', (ev) => { const it = ev.target.closest('[data-item]'); if (it) it.classList.remove('is-collapsed'); }, true);

    form.addEventListener('click', (ev) => {
      const t = ev.target.closest('button');
      if (!t) return;
      const item = t.closest('[data-item]');
      if (t.matches('[data-toggle]') && item) {
        item.classList.toggle('is-collapsed');
        t.setAttribute('aria-expanded', String(!item.classList.contains('is-collapsed')));
      } else if (t.matches('[data-move]') && item) {
        const dir = +t.dataset.move;
        const sib = dir < 0 ? item.previousElementSibling : item.nextElementSibling;
        if (sib) { dir < 0 ? wrap.insertBefore(item, sib) : wrap.insertBefore(sib, item); renumber(wrap); dirty = true; item.scrollIntoView({ block: 'nearest', behavior: 'smooth' }); }
      } else if (t.matches('[data-del]') && item) {
        const title = $('[data-title]', item)?.textContent.trim();
        if (window.confirm('Odstrániť položku' + (title ? ' „' + title + '“' : '') + '? Zmena sa prejaví až po uložení.')) { item.remove(); renumber(wrap); dirty = true; }
      } else if (t.matches('[data-add]')) {
        const tpl = $('[data-template]', form);
        const id = 'n' + Date.now().toString(36) + Math.floor(Math.random() * 1e3);
        const holder = document.createElement('div');
        holder.innerHTML = tpl.innerHTML.replaceAll('__IDX__', id);
        const node = holder.firstElementChild;
        wrap.appendChild(node);
        renumber(wrap);
        dirty = true;
        node.scrollIntoView({ block: 'center', behavior: 'smooth' });
        $('input[type=text], textarea', node)?.focus({ preventScroll: true });
      } else if (t.matches('[data-reset]')) {
        const box = t.closest('.tfield');
        const def = box.dataset.default;
        const inp = $('input[type=text], textarea', box);
        if (inp) inp.value = def;
        const sel = $('select', box);
        if (sel) { sel.value = def; sel.dispatchEvent(new Event('change', { bubbles: true })); }
        box.classList.remove('is-changed');
        t.hidden = true;
      }
    });

    // živý názov položky v hlavičke
    form.addEventListener('input', (ev) => {
      const inp = ev.target;
      if (inp.matches('[data-live-title]')) {
        const t = $('[data-title]', inp.closest('[data-item]'));
        if (t) t.textContent = inp.value.trim() || 'Nová položka';
      }
      const tf = inp.closest('.tfield');
      if (tf && (inp.matches('input[type=text], textarea'))) {
        const ch = inp.value !== tf.dataset.default;
        tf.classList.toggle('is-changed', ch);
        const r = $('[data-reset]', tf); if (r) r.hidden = !ch;
      }
    });
    form.addEventListener('change', (ev) => {
      const tf = ev.target.closest('.tfield');
      if (tf && ev.target.matches('select')) {
        const ch = ev.target.value !== tf.dataset.default;
        tf.classList.toggle('is-changed', ch);
        const r = $('[data-reset]', tf); if (r) r.hidden = !ch;
      }
    });
  });

  /* výber obrázka: náhľad podľa zoznamu / nahratého súboru */
  document.addEventListener('change', (ev) => {
    const t = ev.target;
    const pick = t.closest('[data-imgpick]');
    if (t.matches('[data-imgselect]') && pick) {
      const img = $('img', pick);
      if (t.value) { img.src = pick.dataset.base + t.value; img.hidden = false; } else { img.hidden = true; }
    }
    if (t.matches('[data-imgfile]')) {
      const box = t.closest('.imgpick__ctl, .vidpick, .slot__ctl, form') || t.parentElement;
      const nameEl = $('[data-imgname]', box) || $('[data-imgname]', t.closest('form'));
      const f = t.files && t.files[0];
      if (nameEl) nameEl.textContent = t.files && t.files.length ? (t.files.length > 1 ? t.files.length + ' súborov vybraných' : '✓ ' + f.name) : '';
      if (pick && f && f.type.startsWith('image/')) {
        const img = $('img', pick);
        img.src = URL.createObjectURL(f); img.hidden = false;
      }
    }
  });

  /* editor článku: tlačidlá označia text správnymi značkami */
  document.addEventListener('click', (ev) => {
    const b = ev.target.closest('.tb');
    if (!b) return;
    const ta = $('textarea', b.closest('[data-htmled]'));
    const s = ta.selectionStart, e = ta.selectionEnd;
    const sel = ta.value.slice(s, e);
    const cmd = b.dataset.cmd;
    let out;
    if (cmd === 'ul' || cmd === 'ol') {
      const lines = (sel || 'Položka').split(/\n/).filter(l => l.trim());
      out = '<' + cmd + '>\n' + lines.map(l => '<li>' + l.trim() + '</li>').join('\n') + '\n</' + cmd + '>';
    } else if (cmd === 'a') {
      const url = window.prompt('Adresa odkazu (napr. https://… alebo kontakt.php):', 'https://');
      if (!url) return;
      out = '<a href="' + url.replace(/"/g, '&quot;') + '">' + (sel || 'text odkazu') + '</a>';
    } else if (cmd === 'tip') {
      out = '<div class="callout"><strong>Tip:</strong> ' + (sel || 'Text tipu') + '</div>';
    } else {
      out = '<' + cmd + '>' + (sel || 'text') + '</' + cmd + '>';
    }
    ta.setRangeText(out, s, e, 'select');
    ta.focus();
    ta.dispatchEvent(new Event('input', { bubbles: true }));
  });

  /* filtrovanie tabuľky odberateľov */
  const fi = $('[data-filter-input]');
  if (fi) {
    const rows = $$('[data-filter-row]'), cnt = $('[data-filter-count]');
    fi.addEventListener('input', () => {
      const q = fi.value.trim().toLowerCase();
      let n = 0;
      rows.forEach(r => { const ok = !q || r.dataset.filterRow.includes(q); r.hidden = !ok; if (ok) n++; });
      if (cnt) cnt.textContent = n;
    });
  }

  /* kopírovanie e-mailov */
  $$('[data-copy]').forEach(btn => btn.addEventListener('click', async () => {
    const text = btn.dataset.copy;
    try { await navigator.clipboard.writeText(text); }
    catch { const ta = document.createElement('textarea'); ta.value = text; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); ta.remove(); }
    const old = btn.textContent; btn.textContent = '✓ Skopírované'; setTimeout(() => { btn.textContent = old; }, 2000);
  }));
})();
