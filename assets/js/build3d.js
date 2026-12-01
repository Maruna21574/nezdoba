/**
 * NEZDOBA – 3D vizualizácia výstavby domu riadená skrolovaním.
 * Načítava sa lenže keď je sekcia blízko viditeľnej oblasti (three.js ~670 kB).
 */
import * as THREE from '../vendor/three.module.min.js';

const clamp01 = x => Math.min(1, Math.max(0, x));
const ease = t => 1 - Math.pow(1 - t, 3);
const easeIO = t => (t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);
const seg = (p, a, b) => clamp01((p - a) / (b - a));
const mat = (c, o = {}) => new THREE.MeshStandardMaterial({ color: c, roughness: .88, metalness: 0, ...o });

const STAGES = [0, .16, .34, .62, .84]; // začiatky fáz: plán, základy, hrubá stavba, strecha, dokončenie

export function init(section) {
  const canvas = section.querySelector('.b3d__canvas');
  const steps = [...section.querySelectorAll('.b3d__steps li')];
  const bar = section.querySelector('.b3d__progress i');
  const label = section.querySelector('[data-b3d-label]');
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const forced = new URLSearchParams(location.search).get('p3d');

  let renderer;
  try {
    renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true, powerPreference: 'high-performance' });
  } catch (e) { section.classList.add('is-fallback'); return; }
  renderer.setPixelRatio(Math.min(devicePixelRatio || 1, 2));
  renderer.shadowMap.enabled = true;
  renderer.shadowMap.type = THREE.PCFSoftShadowMap;
  renderer.outputColorSpace = THREE.SRGBColorSpace;
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.08;

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(30, 1, .5, 250);

  /* ---------- Svetlá ---------- */
  scene.add(new THREE.HemisphereLight(0xe6efff, 0x3b3328, 1.0));
  const sun = new THREE.DirectionalLight(0xfff0dc, 2.7);
  sun.position.set(14, 22, 12);
  sun.castShadow = true;
  sun.shadow.mapSize.set(2048, 2048);
  Object.assign(sun.shadow.camera, { left: -22, right: 22, top: 22, bottom: -22, near: 1, far: 70 });
  sun.shadow.bias = -0.0004;
  sun.shadow.normalBias = 0.04;
  scene.add(sun);
  const rim = new THREE.DirectionalLight(0xff8a50, .9);
  rim.position.set(-16, 8, -14);
  scene.add(rim);

  /* ---------- Podstavec (pozemok) ---------- */
  const world = new THREE.Group();
  scene.add(world);
  const side = mat(0x2c3235), top = mat(0xc4cfb4, { roughness: 1 });
  const plinth = new THREE.Mesh(new THREE.BoxGeometry(27, .7, 22), [side, side, top, side, side, side]);
  plinth.position.y = -.35;
  plinth.receiveShadow = true;
  world.add(plinth);

  const grid = new THREE.GridHelper(26, 26, 0xef6b35, 0xffffff);
  grid.position.y = .02;
  grid.material.transparent = true;
  world.add(grid);

  /* Obrys pôdorysu + kolíky (fáza Plán) */
  const HX = 5.2, HZ = 3.7;
  const orange = mat(0xef6b35, { roughness: .5 });
  const strips = [
    { a: [-HX, HZ], d: [1, 0], L: 2 * HX }, { a: [HX, HZ], d: [0, -1], L: 2 * HZ },
    { a: [HX, -HZ], d: [-1, 0], L: 2 * HX }, { a: [-HX, -HZ], d: [0, 1], L: 2 * HZ },
  ].map(s => {
    const m = new THREE.Mesh(new THREE.BoxGeometry(1, .06, .12), orange);
    m.rotation.y = s.d[0] === 0 ? Math.PI / 2 : 0;
    m.position.y = .05;
    world.add(m); return { ...s, m };
  });
  const stakes = [[-HX, HZ], [HX, HZ], [HX, -HZ], [-HX, -HZ]].map(([x, z]) => {
    const g = new THREE.Group();
    const post = new THREE.Mesh(new THREE.BoxGeometry(.14, 1.4, .14), mat(0xf4f1ea));
    post.position.y = .7; post.castShadow = true;
    const cap = new THREE.Mesh(new THREE.BoxGeometry(.16, .25, .16), orange);
    cap.position.y = 1.4;
    g.add(post, cap); g.position.set(x, 0, z); world.add(g); return g;
  });

  /* ---------- Základy ---------- */
  const gravel = new THREE.Mesh(new THREE.BoxGeometry(12.2, .1, 9.2), mat(0x8e897f, { roughness: 1 }));
  gravel.position.y = .05; gravel.receiveShadow = true; world.add(gravel);
  const slab = new THREE.Mesh(new THREE.BoxGeometry(11, .4, 8), mat(0xb3b8ba, { roughness: .95 }));
  slab.castShadow = slab.receiveShadow = true; world.add(slab);
  const BASE = .4; // horná hrana dosky

  /* ---------- Murivo – tvárnice ---------- */
  const BW = .5, BH = .25, BT = .4, COURSES = 12, WALL_H = COURSES * BH;
  // steny: stred, os, dĺžka, otvory (u = poloha, w = šírka, v0 = spodok, h = výška)
  const walls = [
    { name: 'front', c: [0, HZ - .4], ax: 'x', len: 10.4, open: [{ u: -1.6, w: 1.1, v0: 0, h: 2.1, door: true }, { u: 1.7, w: 1.8, v0: .9, h: 1.3 }, { u: 3.9, w: 1.0, v0: .9, h: 1.3 }] },
    { name: 'right', c: [HX - .4, 0], ax: 'z', len: 6.6, open: [{ u: -.8, w: 1.4, v0: .9, h: 1.3 }] },
    { name: 'back', c: [0, -(HZ - .4)], ax: 'x', len: 10.4, open: [{ u: -3, w: 1.4, v0: .9, h: 1.3 }, { u: .2, w: 1.4, v0: .9, h: 1.3 }, { u: 3.2, w: 1.4, v0: .9, h: 1.3 }] },
    { name: 'left', c: [-(HX - .4), 0], ax: 'z', len: 6.6, open: [{ u: 0, w: 1.4, v0: .9, h: 1.3 }] },
  ];
  const dummy = new THREE.Object3D();
  const placed = [];
  for (let j = 0; j < COURSES; j++) {
    const v = BASE + BH / 2 + j * BH;
    for (const w of walls) {
      const off = (j % 2) * .25;
      for (let u0 = -w.len / 2 - .25 + off; u0 < w.len / 2; u0 += BW) {
        const vv = v - BASE;
        const l = Math.max(u0, -w.len / 2), r = Math.min(u0 + BW, w.len / 2), wd = r - l;
        if (wd < .07) continue;
        const u = (l + r) / 2;
        const hit = w.open.some(o => u + wd / 2 > o.u - o.w / 2 + .02 && u - wd / 2 < o.u + o.w / 2 - .02 && vv + BH / 2 > o.v0 + .02 && vv - BH / 2 < o.v0 + o.h - .02);
        if (hit) continue;
        const x = w.ax === 'x' ? w.c[0] + u : w.c[0];
        const z = w.ax === 'z' ? w.c[1] + u : w.c[1];
        placed.push({ x, y: v, z, rot: w.ax === 'z' ? Math.PI / 2 : 0, sx: wd / BW });
      }
    }
  }
  const wallMat = mat(0x9aa09a, { roughness: .95 });
  const blocks = new THREE.InstancedMesh(new THREE.BoxGeometry(BW - .012, BH - .012, BT), wallMat, placed.length);
  blocks.castShadow = blocks.receiveShadow = true;
  const col = new THREE.Color();
  placed.forEach((b, i) => {
    dummy.position.set(b.x, b.y, b.z); dummy.rotation.set(0, b.rot, 0); dummy.scale.set(b.sx, 1, 1); dummy.updateMatrix();
    blocks.setMatrixAt(i, dummy.matrix);
    const s = .9 + Math.random() * .08; blocks.setColorAt(i, col.setRGB(s, s, s * .99));
  });
  blocks.count = 0;
  world.add(blocks);

  /* Štíty */
  const gableShape = new THREE.Shape([new THREE.Vector2(-HZ + .15, 0), new THREE.Vector2(HZ - .15, 0), new THREE.Vector2(0, 2.4)]);
  const gableGeo = new THREE.ExtrudeGeometry(gableShape, { depth: BT, bevelEnabled: false });
  gableGeo.rotateY(Math.PI / 2); gableGeo.translate(-BT / 2, 0, 0);
  const gables = [-1, 1].map(s => {
    const m = new THREE.Mesh(gableGeo, wallMat);
    m.position.set(s * (HX - .4), BASE + WALL_H, 0);
    m.castShadow = m.receiveShadow = true; m.scale.y = 0; world.add(m); return m;
  });

  /* ---------- Strecha ---------- */
  const RIDGE = BASE + WALL_H + 2.4, TH = Math.atan2(2.4, HZ - .15);
  const SL = Math.hypot(2.4, HZ - .15) + .55;
  const woodM = mat(0xd9b27c, { roughness: .8 }), roofM = mat(0x2f3539, { roughness: .6, metalness: .15 });
  const NR = 13;
  const rafters = [];
  for (let i = 0; i < NR; i++) {
    const x = -HX + .5 + i * ((2 * HX - 1) / (NR - 1));
    for (const s of [1, -1]) {
      const g = new THREE.Group();
      g.position.set(x, RIDGE - .05, 0); g.rotation.x = s * TH;
      const m = new THREE.Mesh(new THREE.BoxGeometry(.1, .18, SL), woodM);
      m.position.z = s * (SL / 2 - .1); m.castShadow = true; g.add(m);
      g.scale.set(1, 0, 1); world.add(g); rafters.push({ g, i, s });
    }
  }
  const roofPanels = [1, -1].map(s => {
    const g = new THREE.Group();
    g.position.set(0, RIDGE + .06, 0); g.rotation.x = s * TH;
    const m = new THREE.Mesh(new THREE.BoxGeometry(HX * 2 + .9, .14, SL), roofM);
    m.position.set(0, .08, s * (SL / 2 - .1)); m.castShadow = m.receiveShadow = true; g.add(m);
    g.visible = false; world.add(g); return g;
  });
  const ridgeCap = new THREE.Mesh(new THREE.BoxGeometry(HX * 2 + .9, .2, .34), mat(0x22272a));
  ridgeCap.position.y = RIDGE + .2; ridgeCap.visible = false; ridgeCap.castShadow = true; world.add(ridgeCap);

  /* ---------- Dokončenie ---------- */
  const glassM = mat(0x8fb9dc, { roughness: .08, metalness: .4, transparent: true, opacity: .88 });
  const frameM = mat(0x23292c, { roughness: .5 }), doorM = mat(0xef6b35, { roughness: .45 });
  const fins = [];
  walls.forEach(w => w.open.forEach(o => {
    const g = new THREE.Group();
    const th = .16, fw = .07;
    const rotY = w.ax === 'z' ? Math.PI / 2 : 0;
    const cx = w.ax === 'x' ? w.c[0] + o.u : w.c[0], cz = w.ax === 'z' ? w.c[1] + o.u : w.c[1];
    g.position.set(cx, BASE + o.v0 + o.h / 2, cz); g.rotation.y = rotY;
    if (o.door) {
      const d = new THREE.Mesh(new THREE.BoxGeometry(o.w - .04, o.h - .02, .09), doorM); d.castShadow = true; g.add(d);
      const knob = new THREE.Mesh(new THREE.SphereGeometry(.05, 12, 12), mat(0xf4f1ea)); knob.position.set(o.w / 2 - .18, 0, .08); g.add(knob);
    } else {
      const gl = new THREE.Mesh(new THREE.BoxGeometry(o.w - .08, o.h - .08, .05), glassM); g.add(gl);
      for (const [sx, sy, w2, h2] of [[0, o.h / 2 - fw / 2, o.w, fw], [0, -o.h / 2 + fw / 2, o.w, fw], [-o.w / 2 + fw / 2, 0, fw, o.h], [o.w / 2 - fw / 2, 0, fw, o.h], [0, 0, fw * .6, o.h]]) {
        const f = new THREE.Mesh(new THREE.BoxGeometry(w2, h2, th), frameM); f.position.set(sx, sy, 0); f.castShadow = true; g.add(f);
      }
      const sill = new THREE.Mesh(new THREE.BoxGeometry(o.w + .2, .06, .3), mat(0xe8e4db)); sill.position.set(0, -o.h / 2 - .02, .12); g.add(sill);
    }
    g.scale.setScalar(0); world.add(g); fins.push({ g, k: Math.random() });
  }));
  const chimney = new THREE.Mesh(new THREE.BoxGeometry(.8, 1.7, .8), mat(0x4b5155));
  chimney.position.set(2.6, RIDGE - .1, -.6); chimney.scale.y = 0; chimney.castShadow = true; world.add(chimney);

  const pathM = mat(0xcfcac0, { roughness: 1 });
  const path = new THREE.Mesh(new THREE.BoxGeometry(1.5, .06, 6.4), pathM);
  path.position.set(-1.6, .03, HZ + 3.3); path.receiveShadow = true; path.scale.z = 0; world.add(path);
  const drive = new THREE.Mesh(new THREE.BoxGeometry(4.6, .06, 4.2), mat(0xb9b4aa, { roughness: 1 }));
  drive.position.set(4.3, .03, HZ + 2.9); drive.receiveShadow = true; drive.scale.set(0, 1, 1); world.add(drive);

  const trees = [[-10.5, 5.5], [-11, -1.5], [10.5, -6.5], [11, 3.5], [6.5, -8.5], [-6.5, 8]].map(([x, z], i) => {
    const g = new THREE.Group();
    const trunk = new THREE.Mesh(new THREE.CylinderGeometry(.14, .2, 1.2, 8), mat(0x6b4f35)); trunk.position.y = .6; trunk.castShadow = true;
    const k1 = new THREE.Mesh(new THREE.ConeGeometry(1.1, 2.4, 9), mat(0x5d8c48)); k1.position.y = 2.1; k1.castShadow = true;
    const k2 = new THREE.Mesh(new THREE.ConeGeometry(.85, 2, 9), mat(0x6b9a54)); k2.position.y = 3.3; k2.castShadow = true;
    g.add(trunk, k1, k2); g.position.set(x, 0, z); g.scale.setScalar(0); world.add(g); return { g, k: i / 6, s: .85 + (i % 3) * .18 };
  });

  /* ---------- Žeriav ---------- */
  const yellow = mat(0xf2b705, { roughness: .55 });
  const crane = new THREE.Group(); crane.position.set(-9.8, 0, -6.6); world.add(crane);
  const mast = new THREE.Mesh(new THREE.BoxGeometry(.55, 13, .55), yellow); mast.position.y = 6.5; mast.castShadow = true; crane.add(mast);
  for (let i = 0; i < 6; i++) { const x = new THREE.Mesh(new THREE.BoxGeometry(.7, .1, .7), mat(0x23292c)); x.position.y = 1 + i * 2.1; crane.add(x); }
  const jib = new THREE.Group(); jib.position.y = 13.2; crane.add(jib);
  const arm = new THREE.Mesh(new THREE.BoxGeometry(17, .4, .5), yellow); arm.position.x = 4; arm.castShadow = true; jib.add(arm);
  const cw = new THREE.Mesh(new THREE.BoxGeometry(1.5, 1.1, 1), mat(0x4b5155)); cw.position.x = -3.9; jib.add(cw);
  const cab = new THREE.Mesh(new THREE.BoxGeometry(1, .9, .9), mat(0xe8e4db)); cab.position.set(.4, -.7, .55); jib.add(cab);
  const rope = new THREE.Mesh(new THREE.BoxGeometry(.04, 6, .04), mat(0x23292c)); rope.position.set(9, -3.2, 0); jib.add(rope);
  const hook = new THREE.Mesh(new THREE.BoxGeometry(.5, .35, .5), orange); hook.position.set(9, -6.3, 0); jib.add(hook);
  crane.scale.setScalar(0);

  /* ---------- Kamera ---------- */
  let aspect = 1.6, sizeW = 1, sizeH = 1;
  function resize() {
    const r = canvas.parentElement.getBoundingClientRect();
    sizeW = Math.max(1, Math.round(r.width)); sizeH = Math.max(1, Math.round(r.height));
    renderer.setSize(sizeW, sizeH, false);
    aspect = sizeW / sizeH;
    camera.aspect = aspect;
    camera.fov = aspect < 1.25 ? 44 : 30;
    if (aspect > 1.25) camera.setViewOffset(sizeW, sizeH, -sizeW * .17, 0, sizeW, sizeH); else camera.clearViewOffset();
    camera.updateProjectionMatrix();
    needs = true;
  }
  new ResizeObserver(resize).observe(canvas.parentElement);

  /* ---------- Postup ---------- */
  let target = reduce ? 1 : 0, cur = reduce ? 1 : 0, needs = true, visible = true;
  if (forced !== null) { target = cur = clamp01(+forced); }
  const sticky = canvas.parentElement;
  function readScroll() {
    if (forced !== null || reduce) return;
    const r = section.getBoundingClientRect();
    const total = section.offsetHeight - innerHeight;
    target = clamp01(-r.top / Math.max(1, total));
  }
  addEventListener('scroll', readScroll, { passive: true }); readScroll();

  function apply(p) {
    // Plán
    const sPlan = seg(p, 0, .13);
    strips.forEach((s, i) => {
      const t = ease(seg(sPlan, i * .22, i * .22 + .3)); const L = s.L * t;
      s.m.scale.x = Math.max(.0001, L);
      s.m.position.set(s.a[0] + s.d[0] * L / 2, .05, s.a[1] + s.d[1] * L / 2);
    });
    stakes.forEach((g, i) => { g.scale.y = Math.max(.001, ease(seg(p, i * .02, .08 + i * .02))); g.visible = g.scale.y > .0015; });
    grid.material.opacity = .35 * (1 - ease(seg(p, .18, .4)));
    grid.visible = grid.material.opacity > .01;
    // Základy
    const fGrav = ease(seg(p, .12, .2)); gravel.scale.set(Math.max(.0001, fGrav), 1, Math.max(.0001, fGrav)); gravel.visible = fGrav > .002;
    const fSlab = ease(seg(p, .17, .33)); slab.scale.set(1, Math.max(.001, fSlab), 1); slab.position.y = .2 * fSlab + .05 * (1 - fSlab);
    slab.visible = fSlab > .002;
    // Hrubá stavba
    const tw = seg(p, .35, .62);
    blocks.count = Math.floor(placed.length * tw); blocks.visible = blocks.count > 0;
    // Strecha
    const sr = seg(p, .62, .85);
    gables.forEach(m => { m.scale.y = Math.max(.0001, ease(seg(sr, 0, .25))); m.visible = m.scale.y > .002; });
    rafters.forEach(r => {
      const a = (r.i / (NR - 1)) * .5, t = ease(seg(sr, a, a + .22));
      r.g.scale.set(1, Math.max(.0001, t), 1); r.g.position.y = RIDGE - .05 + (1 - t) * 1.2; r.g.visible = t > .002;
    });
    const tr = easeIO(seg(sr, .6, 1));
    roofPanels.forEach((g, i) => { g.visible = tr > .002; g.position.y = RIDGE + .06 + (1 - tr) * 6; g.position.x = (i ? 1 : -1) * (1 - tr) * 0; });
    ridgeCap.visible = tr > .98;
    // Dokončenie
    const sf = seg(p, .84, 1);
    wallMat.color.lerpColors(new THREE.Color(0x9aa09a), new THREE.Color(0xfbf8f2), ease(seg(p, .8, .9)));
    fins.forEach(f => { const t = ease(seg(sf, .05 + f.k * .35, .3 + f.k * .35)); f.g.scale.setScalar(Math.max(.0001, t)); f.g.visible = t > .002; });
    chimney.scale.y = Math.max(.0001, ease(seg(sf, .3, .55))); chimney.visible = chimney.scale.y > .002; chimney.position.y = RIDGE - .1 + .85 * chimney.scale.y - .85;
    path.scale.z = Math.max(.0001, ease(seg(sf, .35, .7))); path.position.z = HZ + .1 + 3.2 * path.scale.z; path.visible = path.scale.z > .002;
    drive.scale.x = Math.max(.0001, ease(seg(sf, .45, .8))); drive.position.x = 2 + 2.3 * drive.scale.x; drive.visible = drive.scale.x > .002;
    trees.forEach(t => { const k = ease(seg(sf, .15 + t.k * .5, .4 + t.k * .5)); t.g.scale.setScalar(Math.max(.0001, k * t.s)); t.g.visible = k > .002; });
    // Žeriav
    const cIn = ease(seg(p, .15, .22)), cOut = ease(seg(p, .88, .96));
    crane.scale.setScalar(Math.max(.0001, cIn * (1 - cOut)));
    crane.visible = crane.scale.x > .001;
    jib.rotation.y = .6 + p * 5.2;
    // Kamera
    const ang = -.85 + p * 1.45, rad = (46 - p * 4) * (aspect < 1.25 ? Math.min(1.45, 1 + (1.25 - aspect) * .6) : 1), h = 19 - p * 4;
    camera.position.set(Math.sin(ang) * rad, h, Math.cos(ang) * rad);
    camera.lookAt(0, 1.6 + p * .8, 0);
  }

  /* ---------- UI (texty fáz) ---------- */
  let active = -1;
  function ui(p) {
    let idx = 0; STAGES.forEach((s, i) => { if (p >= s - .0001) idx = i; });
    if (idx !== active) {
      active = idx;
      steps.forEach((li, i) => { li.classList.toggle('is-active', i === idx); li.classList.toggle('is-done', i < idx); });
      if (label) label.textContent = steps[idx]?.dataset.label || '';
    }
    if (bar) bar.style.transform = `scaleX(${p})`;
  }

  /* ---------- Slučka ---------- */
  function frame() {
    if (visible) {
      cur += (target - cur) * (reduce || forced !== null ? 1 : .085);
      if (Math.abs(target - cur) < .0003) cur = target;
      if (needs || cur !== lastP) { apply(cur); ui(cur); renderer.render(scene, camera); needs = false; lastP = cur; }
    }
    requestAnimationFrame(frame);
  }
  let lastP = -1;
  new IntersectionObserver(([e]) => { visible = e.isIntersecting; if (visible) needs = true; }, { rootMargin: '100px' }).observe(sticky.parentElement);
  resize(); frame();
  section.classList.add('is-ready');
  window.__b3d = { scene, set: p => { target = clamp01(p); needs = true; } };
}
