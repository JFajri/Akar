/* =========================================================
   AKAR — interactions
   ========================================================= */
document.addEventListener("DOMContentLoaded", () => {

  /* ---------- Nav ---------- */
  const nav = document.getElementById("nav");
  const navToggle = document.getElementById("navToggle");
  const navLinks = document.getElementById("navLinks");

  if (nav) {
    const onScroll = () => nav.classList.toggle("is-scrolled", window.scrollY > 40);
    document.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
    navToggle.addEventListener("click", () => nav.classList.toggle("is-open"));
    navLinks.querySelectorAll("a").forEach(a =>
      a.addEventListener("click", () => nav.classList.remove("is-open"))
    );
  }

  /* ---------- Hero intro ---------- */
  const hero = document.querySelector(".hero");
  if (hero) requestAnimationFrame(() => setTimeout(() => hero.classList.add("is-ready"), 150));

  /* ---------- Scroll reveal ---------- */
  const revealEls = document.querySelectorAll(".reveal");
  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => entry.target.classList.add("in-view"), i * 60);
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15, rootMargin: "0px 0px -60px 0px" });
  revealEls.forEach(el => io.observe(el));

  /* ---------- Custom cursor (desktop only) ---------- */
  const cursor = document.getElementById("cursorDot");
  if (cursor && matchMedia("(hover:hover) and (pointer:fine)").matches) {
    window.addEventListener("mousemove", (e) => {
      cursor.style.left = e.clientX + "px";
      cursor.style.top = e.clientY + "px";
    });
    document.querySelectorAll("a, button, .practice__item, .moment, .profile, .explore__card, .card, .rank a").forEach(el => {
      el.addEventListener("mouseenter", () => cursor.classList.add("is-big"));
      el.addEventListener("mouseleave", () => cursor.classList.remove("is-big"));
    });
  }

  /* ---------- 3D hero object ---------- */
  initHeroScene();

  initDynamic();
});

function initHeroScene() {
  const canvas = document.getElementById("heroCanvas");
  if (!canvas || typeof THREE === "undefined") return;

  const heroSection = document.querySelector(".hero");
  const colors = { deep: 0x263e1b, mid: 0x8ba33c, soft: 0xc4d482 };

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(45, canvas.clientWidth / canvas.clientHeight, 0.1, 100);
  camera.position.set(0, 0, 9);

  const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

  const resize = () => {
    const w = canvas.clientWidth, h = canvas.clientHeight;
    renderer.setSize(w, h, false);
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
  };
  resize();

  /* --- central "seed": layered wireframe icosahedra --- */
  const seedGroup = new THREE.Group();

  const geoOuter = new THREE.IcosahedronGeometry(2.35, 1);
  const matOuter = new THREE.MeshBasicMaterial({ color: colors.deep, wireframe: true, transparent: true, opacity: 0.5 });
  const outer = new THREE.Mesh(geoOuter, matOuter);
  seedGroup.add(outer);

  const geoInner = new THREE.IcosahedronGeometry(1.55, 1);
  const matInner = new THREE.MeshBasicMaterial({ color: colors.mid, wireframe: true, transparent: true, opacity: 0.65 });
  const inner = new THREE.Mesh(geoInner, matInner);
  seedGroup.add(inner);

  const geoCore = new THREE.IcosahedronGeometry(0.85, 0);
  const matCore = new THREE.MeshBasicMaterial({ color: colors.soft, wireframe: true, transparent: true, opacity: 0.9 });
  const core = new THREE.Mesh(geoCore, matCore);
  seedGroup.add(core);

  scene.add(seedGroup);

  /* --- orbiting particle field (like drifting spores) --- */
  const particleCount = 260;
  const positions = new Float32Array(particleCount * 3);
  for (let i = 0; i < particleCount; i++) {
    const r = 3.4 + Math.random() * 3.4;
    const theta = Math.random() * Math.PI * 2;
    const phi = Math.acos(2 * Math.random() - 1);
    positions[i * 3] = r * Math.sin(phi) * Math.cos(theta);
    positions[i * 3 + 1] = r * Math.sin(phi) * Math.sin(theta) * 0.6;
    positions[i * 3 + 2] = r * Math.cos(phi);
  }
  const particleGeo = new THREE.BufferGeometry();
  particleGeo.setAttribute("position", new THREE.BufferAttribute(positions, 3));
  const particleMat = new THREE.PointsMaterial({ color: colors.mid, size: 0.045, transparent: true, opacity: 0.55 });
  const particles = new THREE.Points(particleGeo, particleMat);
  scene.add(particles);

  /* --- pointer parallax --- */
  const pointer = { x: 0, y: 0 };
  const target = { x: 0, y: 0 };
  window.addEventListener("pointermove", (e) => {
    pointer.x = (e.clientX / window.innerWidth) * 2 - 1;
    pointer.y = (e.clientY / window.innerHeight) * 2 - 1;
  });

  let scrollFactor = 0;
  window.addEventListener("scroll", () => {
    scrollFactor = Math.min(window.scrollY / (heroSection.offsetHeight || 1), 1);
  }, { passive: true });

  const clock = new THREE.Clock();

  function animate() {
    const t = clock.getElapsedTime();

    target.x += (pointer.x - target.x) * 0.04;
    target.y += (pointer.y - target.y) * 0.04;

    seedGroup.rotation.y = t * 0.16 + target.x * 0.5;
    seedGroup.rotation.x = t * 0.09 + target.y * 0.35;
    inner.rotation.y = -t * 0.25;
    core.rotation.x = t * 0.3;

    particles.rotation.y = t * 0.025;
    particles.rotation.x = t * 0.012;

    seedGroup.position.y = -scrollFactor * 1.4;
    seedGroup.scale.setScalar(1 - scrollFactor * 0.15);
    camera.position.x = target.x * 0.4;
    camera.position.y = -target.y * 0.25;
    camera.lookAt(0, 0, 0);

    renderer.render(scene, camera);
    requestAnimationFrame(animate);
  }
  animate();

  window.addEventListener("resize", resize);
}


/* =========================================================
   Interaksi halaman dinamis (aman terhadap CSP: tanpa inline JS,
   DOM dibangun dengan textContent — bukan innerHTML)
   ========================================================= */
function initDynamic() {
  const base = document.body.dataset.base || "";

  /* konfirmasi sebelum hapus */
  document.addEventListener("submit", (e) => {
    const msg = e.target.dataset && e.target.dataset.confirm;
    if (msg && !window.confirm(msg)) e.preventDefault();
  });
  document.querySelectorAll("select[data-autosubmit]").forEach(s =>
    s.addEventListener("change", () => s.form.submit())
  );

  /* penghitung karakter */
  document.querySelectorAll("textarea[data-count]").forEach(t => {
    const out = t.closest("form").querySelector("[data-counter]");
    const upd = () => { if (out) out.textContent = t.value.length + " / " + t.maxLength; };
    t.addEventListener("input", upd); upd();
  });

  /* hitung naik statistik */
  const counters = document.querySelectorAll("[data-count]:not(textarea)");
  if (counters.length) {
    const cio = new IntersectionObserver((entries) => {
      entries.forEach(en => {
        if (!en.isIntersecting) return;
        const el = en.target, goal = parseInt(el.dataset.count, 10) || 0, t0 = performance.now(), dur = 1400;
        const tick = (now) => {
          const p = Math.min((now - t0) / dur, 1), eased = 1 - Math.pow(1 - p, 3);
          el.textContent = Math.round(goal * eased).toLocaleString("id-ID");
          if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
        cio.unobserve(el);
      });
    }, { threshold: 0.4 });
    counters.forEach(c => cio.observe(c));
  }

  /* pencarian langsung */
  const box = document.getElementById("search");
  const input = document.getElementById("searchInput");
  const list = document.getElementById("searchResults");
  if (!box || !input || !list) return;

  const open = () => { box.hidden = false; input.focus(); };
  const close = () => { box.hidden = true; input.value = ""; list.replaceChildren(); };
  document.getElementById("searchOpen").addEventListener("click", open);
  document.getElementById("searchClose").addEventListener("click", close);
  box.addEventListener("click", (e) => { if (e.target === box) close(); });
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && !box.hidden) close();
    if (e.key === "/" && box.hidden && !/input|textarea|select/i.test(document.activeElement.tagName)) { e.preventDefault(); open(); }
  });

  let timer = null, seq = 0;
  input.addEventListener("input", () => {
    clearTimeout(timer);
    const q = input.value.trim();
    if (q.length < 2) { list.replaceChildren(); return; }
    timer = setTimeout(async () => {
      const mine = ++seq;
      try {
        const res = await fetch(base + "/api/cari?q=" + encodeURIComponent(q), { headers: { Accept: "application/json" } });
        if (!res.ok || mine !== seq) return;
        const data = await res.json();
        list.replaceChildren(...data.results.map(r => {
          const li = document.createElement("li"), a = document.createElement("a"), b = document.createElement("span"), s = document.createElement("small");
          a.href = r.url; b.textContent = r.title; s.textContent = r.sub;
          a.append(b, s); li.append(a); return li;
        }));
        if (!data.results.length) { const li = document.createElement("li"); li.className = "muted"; li.textContent = "Tidak ada hasil."; list.append(li); }
      } catch (_) { /* abaikan */ }
    }, 220);
  });
}
