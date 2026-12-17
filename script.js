/* =========================================================
   AKAR — interactions
   ========================================================= */
document.addEventListener("DOMContentLoaded", () => {

  /* ---------- Nav ---------- */
  const nav = document.getElementById("nav");
  const navToggle = document.getElementById("navToggle");
  const navLinks = document.getElementById("navLinks");

  const onScroll = () => nav.classList.toggle("is-scrolled", window.scrollY > 40);
  document.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  navToggle.addEventListener("click", () => nav.classList.toggle("is-open"));
  navLinks.querySelectorAll("a").forEach(a =>
    a.addEventListener("click", () => nav.classList.remove("is-open"))
  );

  /* ---------- Hero intro ---------- */
  const hero = document.querySelector(".hero");
  requestAnimationFrame(() => setTimeout(() => hero.classList.add("is-ready"), 150));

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
  if (matchMedia("(hover:hover) and (pointer:fine)").matches) {
    window.addEventListener("mousemove", (e) => {
      cursor.style.left = e.clientX + "px";
      cursor.style.top = e.clientY + "px";
    });
    document.querySelectorAll("a, button, .practice__item, .moment").forEach(el => {
      el.addEventListener("mouseenter", () => cursor.classList.add("is-big"));
      el.addEventListener("mouseleave", () => cursor.classList.remove("is-big"));
    });
  }

  /* ---------- Contact form (frontend only) ---------- */
  const form = document.getElementById("contactForm");
  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const btn = form.querySelector(".btn--wide");
    btn.classList.add("is-sent");
    setTimeout(() => {
      btn.classList.remove("is-sent");
      form.reset();
      form.querySelectorAll("input, textarea").forEach(f => f.blur());
    }, 2600);
  });

  /* ---------- 3D hero object ---------- */
  initHeroScene();
});

function initHeroScene() {
  const canvas = document.getElementById("heroCanvas");
  if (!canvas || typeof THREE === "undefined") return;

  const heroSection = document.querySelector(".hero");
  const colors = { deep: 0x1e3d2a, mid: 0x3f6e4e, soft: 0x8fb79b };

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
