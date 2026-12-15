(() => {
  'use strict';
  document.documentElement.classList.add('js');
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* Mobilné menu */
  const burger = $('#burger'), nav = $('#nav');
  const closeNav = () => { nav.classList.remove('is-open'); burger.setAttribute('aria-expanded', 'false'); document.body.classList.remove('nav-open'); };
  burger?.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');
    burger.setAttribute('aria-expanded', open);
    document.body.classList.toggle('nav-open', open);
  });
  $$('a', nav).forEach(a => a.addEventListener('click', closeNav));

  /* Reveal pri skrolovaní */
  const rev = $$('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }), { threshold: .12, rootMargin: '0px 0px -40px 0px' });
    rev.forEach((el, i) => { el.style.setProperty('--d', ((i % 4) * 0.08) + 's'); io.observe(el); });
  } else rev.forEach(el => el.classList.add('in'));

  /* Počítadlá */
  $$('[data-count]').forEach(el => {
    const end = +el.dataset.count, suf = el.dataset.suffix || '';
    if (!end) return;
    const io = new IntersectionObserver(([e]) => {
      if (!e.isIntersecting) return; io.disconnect();
      const t0 = performance.now();
      const tick = t => { const p = Math.min((t - t0) / 1200, 1); el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))) + suf; if (p < 1) requestAnimationFrame(tick); };
      requestAnimationFrame(tick);
    }, { threshold: .6 });
    io.observe(el);
  });

  /* Galéria – filter + lightbox */
  const items = () => $$('.gallery__item:not([hidden])');
  $$('[data-filter]').forEach(btn => btn.addEventListener('click', () => {
    $$('[data-filter]').forEach(b => b.classList.toggle('is-active', b === btn));
    const f = btn.dataset.filter;
    $$('.gallery__item').forEach(a => { a.hidden = !(f === 'all' || a.dataset.cat === f); a.classList.add('in'); });
  }));

  const lb = $('#lightbox');
  if (lb) {
    let list = [], idx = 0, lastFocus = null;
    const img = $('#lbImg'), title = $('#lbTitle'), text = $('#lbText'), count = $('#lbCount');
    const show = i => {
      idx = (i + list.length) % list.length;
      const a = list[idx];
      img.src = a.href; img.alt = $('img', a).alt;
      title.textContent = a.dataset.title || ''; text.textContent = a.dataset.text || '';
      count.textContent = (idx + 1) + ' / ' + list.length;
      [list[(idx + 1) % list.length], list[(idx - 1 + list.length) % list.length]].forEach(n => { new Image().src = n.href; });
    };
    const open = a => { list = items(); lastFocus = document.activeElement; lb.hidden = false; document.body.style.overflow = 'hidden'; show(list.indexOf(a)); $('.lb-close', lb).focus(); };
    const close = () => { lb.hidden = true; document.body.style.overflow = ''; img.src = ''; lastFocus?.focus(); };
    $$('.gallery__item').forEach(a => a.addEventListener('click', e => { e.preventDefault(); open(a); }));
    lb.addEventListener('click', e => {
      const act = e.target.closest('[data-lb]')?.dataset.lb;
      if (act === 'close' || e.target === lb) close();
      if (act === 'prev') show(idx - 1);
      if (act === 'next') show(idx + 1);
    });
    document.addEventListener('keydown', e => {
      if (lb.hidden) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') show(idx - 1);
      if (e.key === 'ArrowRight') show(idx + 1);
    });
    let x0 = null;
    lb.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', e => { if (x0 === null) return; const dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 50) show(idx + (dx < 0 ? 1 : -1)); x0 = null; });
  }

  /* 3D stavba – three.js sa načíta až tesne pred zobrazením */
  const b3 = $('[data-b3d]');
  if (b3) {
    let loaded = false;
    const load = () => { if (loaded) return; loaded = true; import('./build3d.js').then(m => m.init(b3)).catch(() => b3.classList.add('is-fallback')); };
    if (reduce) b3.classList.add('is-static');
    if ('IntersectionObserver' in window && !location.search.includes('p3d')) {
      new IntersectionObserver((es, o) => { if (es[0].isIntersecting) { load(); o.disconnect(); } }, { rootMargin: '900px 0px' }).observe(b3);
    } else load();
  }

  /* Recenzie – na mobile posuvník s bodkami */
  $$('[data-reviews]').forEach(r => {
    const track = $('.reviews', r), cards = $$('.review', track), dots = $$('[data-dot]', r);
    const idx = () => { const c = cards[0].getBoundingClientRect().width + 14; return Math.min(cards.length - 1, Math.round(track.scrollLeft / c)); };
    track.addEventListener('scroll', () => { const i = idx(); dots.forEach((d, k) => d.classList.toggle('is-active', k === i)); }, { passive: true });
    dots.forEach((d, k) => d.addEventListener('click', () => track.scrollTo({ left: k * (cards[0].getBoundingClientRect().width + 14), behavior: 'smooth' })));
  });

  /* Videá – automatické prehrávanie po zobrazení, tlačidlo zvuku */
  const vids = $$('video[data-autoplay]');
  if ('IntersectionObserver' in window) {
    const vio = new IntersectionObserver(es => es.forEach(e => {
      const v = e.target;
      if (e.isIntersecting) { v.play().catch(() => {}); } else { v.pause(); }
    }), { threshold: .35 });
    vids.forEach(v => vio.observe(v));
  }
  $$('[data-sound]').forEach(b => b.addEventListener('click', () => {
    const v = $('video', b.parentElement), on = v.muted;
    vids.forEach(o => { o.muted = true; const bb = $('[data-sound]', o.parentElement); if (bb) { bb.textContent = '🔇'; } });
    if (on) { v.muted = false; b.textContent = '🔊'; v.play().catch(() => {}); }
  }));

  /* Kalkulačka ponuky */
  const calc = $('[data-calc]'), C = window.NEZDOBA_CALC;
  if (calc && C) {
    const area = $('#calcArea'), areaOut = $('#areaOut');
    const state = () => ({
      type: $('input[name=calc_type]:checked', calc).value,
      urgency: $('input[name=calc_urgency]:checked', calc).value,
      area: +area.value,
      services: $$('input[name=calc_service]:checked', calc).map(i => i.value),
    });
    const fmt = n => n.toLocaleString('sk-SK');
    const compute = s => {
      let sum = C.base * C.types[s.type].factor + Math.max(0, (s.area - 100) / 10) * C.perTenM2;
      s.services.forEach(k => sum += C.services[k].price);
      sum *= C.urgency[s.urgency].factor;
      return { from: Math.max(C.base, Math.round(sum * (1 - C.spread) / 10) * 10), to: Math.max(C.base, Math.round(sum * (1 + C.spread) / 10) * 10) };
    };
    const update = () => {
      const s = state(), r = compute(s);
      areaOut.textContent = s.area;
      $('#calcFrom').textContent = fmt(r.from); $('#calcTo').textContent = fmt(r.to);
      $('#calcSummary').innerHTML =
        `<li><span>Projekt</span><strong>${C.types[s.type].label}</strong></li>` +
        `<li><span>Rozsah</span><strong>${s.area} m²</strong></li>` +
        `<li><span>Služby</span><strong>${s.services.length ? s.services.length + '×' : 'základ'}</strong></li>` +
        `<li><span>Termín</span><strong>${C.urgency[s.urgency].label}</strong></li>`;
      $$('[data-calc-json]').forEach(i => i.value = JSON.stringify(s));
    };
    calc.addEventListener('input', update); calc.addEventListener('change', update); update();
    $('[data-open-offer]')?.addEventListener('click', () => {
      const f = $('#offerForm'); f.hidden = false; update();
      f.scrollIntoView({ behavior: 'smooth', block: 'center' });
      setTimeout(() => $('input[name=name]', f)?.focus({ preventScroll: true }), 500);
    });
  }

  /* Po odoslaní formulára – zameraj správu */
  $('.flash')?.focus();


  /* Hlavička: priehľadná hore, plná po skrolovaní + ukazovateľ čítania */
  const header = $('.site-header'), bar = $('#progress');
  const onScroll = () => {
    const y = scrollY, max = document.documentElement.scrollHeight - innerHeight;
    header?.classList.toggle('is-solid', y > 40);
    if (bar) bar.style.transform = `scaleX(${max > 0 ? Math.min(y / max, 1) : 0})`;
    const bg = $('.page-hero__bg'); if (bg && !reduce && y < innerHeight) bg.style.transform = `translateY(${y * .25}px) scale(1.1)`;
  };
  addEventListener('scroll', onScroll, { passive: true }); onScroll();

  /* Rotujúce slová v hero */
  const rot = $('[data-rotate]');
  if (rot && !reduce) {
    const words = rot.dataset.rotate.split('|'); let wi = 0, ci = words[0].length, del = true;
    const step = () => {
      const w = words[wi];
      if (del) { ci--; if (ci <= 0) { del = false; wi = (wi + 1) % words.length; } }
      else { ci++; if (ci >= words[wi].length) { del = true; rot.textContent = words[wi]; return setTimeout(step, 1700); } }
      rot.textContent = (del ? w : words[wi]).slice(0, ci);
      setTimeout(step, del ? 35 : 70);
    };
    setTimeout(step, 1800);
  }

  /* Interaktívny postup */
  $$('[data-process]').forEach(p => {
    const tabs = $$('.ptab', p), panels = $$('.pstep', p), DUR = 6500;
    let cur = 0, timer = null, manual = false;
    p.style.setProperty('--dur', DUR + 'ms');
    const go = i => {
      cur = (i + tabs.length) % tabs.length;
      tabs.forEach((t, k) => {
        t.classList.remove('is-active'); t.classList.toggle('is-done', k < cur); t.setAttribute('aria-selected', k === cur);
        if (k === cur) { void t.offsetWidth; t.classList.add('is-active'); }
      });
      panels.forEach((s, k) => s.classList.toggle('is-active', k === cur));
    };
    const play = () => { clearTimeout(timer); if (manual || reduce) return; timer = setTimeout(() => { go(cur + 1); play(); }, DUR); };
    tabs.forEach((t, k) => t.addEventListener('click', () => { manual = true; clearTimeout(timer); go(k); tabs.forEach(x => x.style.setProperty('--dur', '0s')); $('.ptab__bar i', t).style.animation = 'none'; $('.ptab__bar i', t).style.width = '100%'; }));
    new IntersectionObserver(([e]) => { e.isIntersecting ? (go(cur), play()) : clearTimeout(timer); }, { threshold: .4 }).observe(p);
  });

  /* Test pripravenosti */
  $$('[data-quiz]').forEach(q => {
    const total = +q.dataset.total, steps = $$('[data-qstep]', q), res = $('[data-qresult]', q);
    let answers = [];
    const setStep = i => {
      steps.forEach((s, k) => s.classList.toggle('is-active', k === i));
      $('[data-q-now]', q).textContent = Math.min(i + 1, total);
      $('[data-q-bar]', q).style.width = (i / total * 100) + '%';
    };
    const finish = () => {
      steps.forEach(s => s.classList.remove('is-active'));
      $('.quiz__top', q).style.visibility = 'hidden';
      const yes = answers.filter(Boolean).length, pct = Math.round(yes / total * 100);
      const [title, text] = pct >= 80
        ? ['Ste takmer pripravení', 'Máte väčšinu podkladov. Stačí doladiť detaily a môžete stavať s istotou.']
        : pct >= 40
          ? ['Dobrý základ, pár vecí chýba', 'Máte rozbehnuté dôležité veci. Pár oblastí treba doriešiť, aby stavba išla hladko.']
          : ['Ideálny čas na plán', 'Pred štartom stavby je najlepšie mať jasný plán. Práve tu vieme pomôcť najviac.'];
      $('[data-r-title]', q).textContent = title; $('[data-r-text]', q).textContent = text;
      const missing = steps.filter((s, k) => !answers[k]);
      $('[data-r-tips]', q).innerHTML = missing.slice(0, 3).map(s => `<li>${s.dataset.tip}</li>`).join('') || '<li>Skvelé – máte všetko podstatné. Rád vám pomôžeme s koordináciou.</li>';
      $('[data-r-cta]', q).href = 'kontakt.php?q=' + encodeURIComponent(`Test pripravenosti na stavbu: ${pct} %. Chýba: ` + (missing.map(s => $('h3', s).textContent.replace('?', '')).join('; ') || 'nič')) + '#formular';
      res.hidden = false; $('[data-q-bar]', q).style.width = '100%';
      const ring = $('[data-ring]', q); ring.style.strokeDashoffset = 327;
      requestAnimationFrame(() => requestAnimationFrame(() => { ring.style.strokeDashoffset = 327 * (1 - pct / 100); }));
      const sc = $('[data-score]', q), t0 = performance.now();
      const tick = t => { const p = Math.min((t - t0) / 1200, 1); sc.textContent = Math.round(pct * p) + ' %'; if (p < 1) requestAnimationFrame(tick); };
      requestAnimationFrame(tick);
    };
    $$('[data-ans]', q).forEach(b => b.addEventListener('click', () => {
      const i = steps.findIndex(s => s.classList.contains('is-active'));
      answers[i] = b.dataset.ans === '1';
      i + 1 < total ? setStep(i + 1) : finish();
    }));
    $('[data-q-reset]', q).addEventListener('click', () => { answers = []; res.hidden = true; $('.quiz__top', q).style.visibility = ''; setStep(0); });
  });

  /* 3D náklon kariet (len myš) */
  if (!reduce && matchMedia('(hover: hover)').matches) {
    $$('.service-card, .price-card, .usp, .step').forEach(c => {
      c.setAttribute('data-tilt', '');
      c.addEventListener('pointermove', e => {
        const r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
        c.style.setProperty('--ry', (x * 7) + 'deg'); c.style.setProperty('--rx', (-y * 7) + 'deg');
      });
      c.addEventListener('pointerleave', () => { c.style.setProperty('--rx', '0deg'); c.style.setProperty('--ry', '0deg'); });
    });
  }
})();
