/* =========================================================
   AKAR — interactions
   ========================================================= */
document.addEventListener("DOMContentLoaded", () => {

  /* ---------- Theme switcher ---------- */
  const themeButtons = document.querySelectorAll(".theme-btn");
  const themeSwitcher = document.getElementById("themeSwitcher");
  const savedTheme = localStorage.getItem("akar-theme") || "pagi";

  // Seluruh isi halaman mengikuti suasana waktu yang dipilih.
  const themeContent = {
    pagi: {
      label: "Pagi · Harapan",
      title: "Harapan",
      description: "Hari baru tidak harus dimulai dengan tergesa. Cukup satu langkah kecil, satu niat baik, dan ruang untuk percaya bahwa sesuatu yang baik bisa tumbuh.",
      heroPrimary: "Mulai pagi",
      heroSecondary: "Temukan harapan",
      philosophyTag: "Harapan — 01",
      philosophyTitle: "Setiap pagi membawa kemungkinan yang belum ditulis.",
      philosophyText: "Pagi adalah ruang untuk memulai kembali. Tidak semua hal harus selesai hari ini; beberapa cukup ditanam sebagai niat, lalu dirawat sedikit demi sedikit.",
      points: [
        ["Niat", "Tentukan satu hal baik yang ingin kamu bawa sepanjang hari."],
        ["Langkah", "Mulai dari sesuatu yang sederhana, tanpa menuntut semuanya sempurna."],
        ["Percaya", "Berikan waktu pada proses yang sedang kamu bangun." ]
      ],
      practiceTag: "Harapan — 02",
      practiceTitle: "Tiga cara memulai hari dengan lebih ringan",
      practices: [
        ["Tarik Napas", "Berhenti sejenak sebelum memulai aktivitas dan rasakan napas pertama hari ini."],
        ["Tulis Niat", "Catat satu hal yang ingin kamu selesaikan atau rasakan hari ini."],
        ["Langkah Kecil", "Kerjakan satu hal sederhana yang membuatmu merasa sudah bergerak maju."]
      ],
      momentsTag: "Harapan — 03",
      momentsTitle: "Hal-hal kecil yang membuat pagi terasa mungkin",
      moments: ["Cahaya pertama di jendela", "Kopi sebelum aktivitas", "Udara pagi yang masih sejuk", "Langkah pertama hari ini"],
      contactTag: "Harapan — 04",
      contactTitle: "Apa yang ingin kamu mulai hari ini?",
      contactDesc: "Tulis satu harapan kecilmu. Tidak perlu besar—cukup sesuatu yang ingin kamu mulai dengan tenang.",
      nameLabel: "Nama kamu",
      emailLabel: "Alamat email",
      messageLabel: "Harapanmu hari ini",
      submitLabel: "Kirim harapan",
      footer: "© 2026 AKAR. Menanam harapan, satu hari pada satu waktu."
    },
    siang: {
      label: "Siang · Cerah",
      title: "Cerah",
      description: "Saat cahaya sedang penuh, biarkan pikiran ikut terbuka. Bergerak, berkarya, dan nikmati hal-hal sederhana yang membuat hari terasa hidup.",
      heroPrimary: "Nikmati terang",
      heroSecondary: "Lihat yang cerah",
      philosophyTag: "Cerah — 01",
      philosophyTitle: "Terang membuat kita melihat apa yang sebelumnya terlewat.",
      philosophyText: "Siang membawa energi untuk bergerak dan melihat lebih jelas. Gunakan terang ini bukan untuk terburu-buru, tetapi untuk hadir sepenuhnya pada apa yang sedang dikerjakan.",
      points: [
        ["Jernih", "Berikan perhatian pada satu hal yang sedang ada di depanmu."],
        ["Bergerak", "Gunakan energi hari ini untuk melakukan sesuatu yang berarti."],
        ["Nikmati", "Sisakan ruang untuk menikmati proses, bukan hanya mengejar hasil."]
      ],
      practiceTag: "Cerah — 02",
      practiceTitle: "Tiga cara menjaga hari tetap terang",
      practices: [
        ["Fokus", "Pilih satu pekerjaan utama dan berikan perhatian penuh selama beberapa saat."],
        ["Bergerak", "Bangun, regangkan tubuh, dan beri mata istirahat dari layar."],
        ["Segarkan", "Minum air, tarik napas, dan kembali pada aktivitas dengan pikiran yang lebih ringan."]
      ],
      momentsTag: "Cerah — 03",
      momentsTitle: "Momen terang yang sering kita lewatkan",
      moments: ["Cahaya masuk dari jendela", "Obrolan singkat yang menyenangkan", "Angin di tengah aktivitas", "Selesainya satu pekerjaan"],
      contactTag: "Cerah — 04",
      contactTitle: "Apa yang membuat harimu terasa cerah?",
      contactDesc: "Ceritakan satu hal sederhana yang sedang membuat hari ini terasa lebih hidup dan menyenangkan.",
      nameLabel: "Nama kamu",
      emailLabel: "Alamat email",
      messageLabel: "Hal yang membuatmu cerah",
      submitLabel: "Bagikan cerita",
      footer: "© 2026 AKAR. Menikmati terang yang sederhana."
    },
    sore: {
      label: "Sore · Santai",
      title: "Santai",
      description: "Hari mulai melambat. Tidak semua waktu harus diisi. Biarkan sore menjadi ruang untuk melepaskan yang berat dan menikmati perjalanan pulang.",
      heroPrimary: "Ambil jeda",
      heroSecondary: "Nikmati sore",
      philosophyTag: "Santai — 01",
      philosophyTitle: "Tidak apa-apa berjalan lebih pelan ketika hari mulai turun.",
      philosophyText: "Sore mengajarkan bahwa berhenti sejenak bukan berarti tertinggal. Ada waktu untuk menyelesaikan, dan ada waktu untuk meletakkan beban agar tubuh dan pikiran kembali punya ruang.",
      points: [
        ["Lepas", "Tinggalkan sebentar hal-hal yang tidak harus kamu bawa sampai malam."],
        ["Bernapas", "Biarkan ritme tubuh turun setelah panjangnya aktivitas hari ini."],
        ["Nikmati", "Perhatikan suasana sekitar tanpa perlu selalu melakukan sesuatu."]
      ],
      practiceTag: "Santai — 02",
      practiceTitle: "Tiga cara menikmati sore tanpa terburu-buru",
      practices: [
        ["Jalan Pelan", "Berjalan sebentar tanpa target, sekadar menikmati udara dan suasana."],
        ["Jauhkan Layar", "Letakkan perangkat untuk beberapa menit dan beri perhatian pada sekitar."],
        ["Musik", "Putar sesuatu yang kamu sukai dan biarkan pikiran beristirahat."]
      ],
      momentsTag: "Santai — 03",
      momentsTitle: "Momen sederhana untuk menurunkan ritme",
      moments: ["Langit berubah warna", "Angin sore di perjalanan pulang", "Duduk tanpa agenda", "Suara kota yang mulai mereda"],
      contactTag: "Santai — 04",
      contactTitle: "Sudah cukup untuk hari ini?",
      contactDesc: "Tulis apa yang ingin kamu lepaskan sebelum malam datang. Tidak perlu diselesaikan—cukup diletakkan sebentar.",
      nameLabel: "Nama kamu",
      emailLabel: "Alamat email",
      messageLabel: "Yang ingin kamu lepaskan",
      submitLabel: "Kirim catatan",
      footer: "© 2026 AKAR. Pelan-pelan juga tetap sampai."
    },
    malam: {
      label: "Malam · Tenang",
      title: "Tenang",
      description: "Ketika dunia mulai sunyi, tidak ada yang perlu dikejar. Malam adalah ruang untuk menutup hari, mendengar diri sendiri, dan beristirahat.",
      heroPrimary: "Masuk ke hening",
      heroSecondary: "Temukan ketenangan",
      philosophyTag: "Tenang — 01",
      philosophyTitle: "Ada hal-hal yang baru terdengar ketika semuanya mulai diam.",
      philosophyText: "Malam memberi jarak dari riuhnya hari. Di dalam hening, kita bisa melihat kembali apa yang telah dilalui tanpa harus menghakimi diri sendiri.",
      points: [
        ["Hening", "Kurangi suara dari luar dan beri ruang untuk mendengar pikiran sendiri."],
        ["Lepas", "Terima bahwa tidak semua urusan hari ini harus selesai malam ini."],
        ["Istirahat", "Biarkan tubuh dan pikiran mendapatkan waktu untuk pulih."]
      ],
      practiceTag: "Tenang — 02",
      practiceTitle: "Tiga cara menutup hari dengan tenang",
      practices: [
        ["Tarik Napas", "Ambil beberapa napas perlahan dan lepaskan ketegangan yang tersisa."],
        ["Refleksi", "Ingat satu hal yang kamu syukuri dari hari ini, sekecil apa pun."],
        ["Matikan Riuh", "Redupkan layar dan notifikasi agar malam punya ruang untuk benar-benar sunyi."]
      ],
      momentsTag: "Tenang — 03",
      momentsTitle: "Hal-hal kecil yang terasa lebih jelas di malam hari",
      moments: ["Cahaya bulan di jendela", "Suara malam yang jauh", "Secangkir minuman hangat", "Detik sebelum mata terpejam"],
      contactTag: "Tenang — 04",
      contactTitle: "Apa yang ingin kamu tinggalkan malam ini?",
      contactDesc: "Tulis satu hal yang ingin kamu lepaskan sebelum beristirahat. Biarkan halaman ini menjadi tempat untuk menaruhnya.",
      nameLabel: "Nama kamu",
      emailLabel: "Alamat email",
      messageLabel: "Yang ingin kamu tinggalkan",
      submitLabel: "Kirim & tenangkan diri",
      footer: "© 2026 AKAR. Menutup hari dengan tenang."
    }
  };

  function updateThemeContent(theme) {
    const content = themeContent[theme] || themeContent.pagi;

    const setText = (selector, value) => {
      const el = document.querySelector(selector);
      if (el) el.textContent = value;
    };

    // Hero
    setText("#themeEyebrow", content.label);
    const title = document.getElementById("themeTitle");
    if (title) title.innerHTML = `<span class="reveal-line"><span>${content.title}</span></span>`;
    setText("#themeDescription", content.description);
    setText(".hero__actions .btn--primary", content.heroPrimary);
    setText(".hero__actions .btn--ghost", content.heroSecondary);

    // Filosofi
    const philosophy = document.querySelector(".philosophy");
    if (philosophy) {
      setText(".philosophy .section-tag", content.philosophyTag);
      setText(".philosophy h2", content.philosophyTitle);
      setText(".philosophy__text > p:nth-of-type(2)", content.philosophyText);
      philosophy.querySelectorAll(".philosophy__points li").forEach((li, i) => {
        if (!content.points[i]) return;
        const span = li.querySelector("span");
        if (span) span.textContent = content.points[i][0];
        li.childNodes.forEach(node => {
          if (node.nodeType === Node.TEXT_NODE && node.textContent.trim()) node.textContent = content.points[i][1];
        });
      });
    }

    // Praktik
    const practice = document.querySelector(".practice");
    if (practice) {
      setText(".practice .section-tag", content.practiceTag);
      setText(".practice h2", content.practiceTitle);
      practice.querySelectorAll(".practice__item").forEach((item, i) => {
        if (!content.practices[i]) return;
        setText("h3", content.practices[i][0]);
        setText("p", content.practices[i][1]);
      });
    }

    // Momen
    const moments = document.querySelector(".moments");
    if (moments) {
      setText(".moments .section-tag", content.momentsTag);
      setText(".moments h2", content.momentsTitle);
      moments.querySelectorAll(".moment span").forEach((el, i) => {
        if (content.moments[i]) el.textContent = content.moments[i];
      });
    }

    // Kontak
    const contact = document.querySelector(".contact");
    if (contact) {
      setText(".contact .section-tag", content.contactTag);
      setText(".contact h2", content.contactTitle);
      setText(".contact__desc", content.contactDesc);
      setText('label[for="name"]', content.nameLabel);
      setText('label[for="email"]', content.emailLabel);
      setText('label[for="message"]', content.messageLabel);
      setText(".btn__label", content.submitLabel);
    }

    // Footer
    setText(".footer > span", content.footer);
  }

  function setTheme(theme) {
    document.body.dataset.theme = theme;
    // Setelah tema dipilih, kembali ke mode ringkas: hanya tema aktif yang terlihat.
    if (themeSwitcher) themeSwitcher.classList.remove("is-open");
    themeButtons.forEach(btn => {
      const active = btn.dataset.theme === theme;
      btn.classList.toggle("is-active", active);
      btn.setAttribute("aria-pressed", active ? "true" : "false");
    });
    localStorage.setItem("akar-theme", theme);
    updateThemeContent(theme);
    window.dispatchEvent(new CustomEvent("akar-theme-change", { detail: { theme } }));
  }

  themeButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      const isActive = btn.classList.contains("is-active");

      // Tombol aktif membuka/menutup daftar pilihan.
      if (isActive && themeSwitcher) {
        themeSwitcher.classList.toggle("is-open");
        return;
      }

      // Tombol lain langsung menjadi tema aktif dan daftar kembali tertutup.
      setTheme(btn.dataset.theme);
    });
  });

  setTheme(savedTheme);


  /* ---------- Dynamic Moon ---------- */
  const moonIcon = document.getElementById("moonIcon");
  const moonFace = document.getElementById("moonFace");
  const moonButton = document.querySelector('.theme-btn[data-theme="malam"]');

  const moonPhases = [
    { name: "Bulan baru", type: "new" },
    { name: "Sabit awal", type: "waxing-crescent" },
    { name: "Perbani awal", type: "first-quarter" },
    { name: "Cembung awal", type: "waxing-gibbous" },
    { name: "Purnama", type: "full" },
    { name: "Cembung akhir", type: "waning-gibbous" },
    { name: "Perbani akhir", type: "last-quarter" },
    { name: "Sabit akhir", type: "waning-crescent" }
  ];

  function getMoonPhase() {
    // Referensi bulan baru: 6 Januari 2000, 18:14 UTC.
    const knownNewMoon = Date.UTC(2000, 0, 6, 18, 14);
    const synodicMonth = 29.530588853;
    const daysSince = (Date.now() - knownNewMoon) / 86400000;
    const age = ((daysSince % synodicMonth) + synodicMonth) % synodicMonth;
    const fraction = age / synodicMonth;
    const index = Math.floor((fraction * 8) + 0.5) % 8;
    return moonPhases[index];
  }

  function renderMoonPhase() {
    if (!moonFace || !moonButton) return;

    const phase = getMoonPhase();

    const parts = {
      new: '<span class="kawah"></span>',
      "waxing-crescent": '<span class="kanan"></span><span class="elips sabit"></span><span class="kawah"></span>',
      "first-quarter": '<span class="kanan"></span><span class="kawah"></span>',
      "waxing-gibbous": '<span class="kanan"></span><span class="elips cembung"></span><span class="kawah"></span>',
      full: '<span class="penuh"></span><span class="kawah"></span>',
      "waning-gibbous": '<span class="kiri"></span><span class="elips cembung"></span><span class="kawah"></span>',
      "last-quarter": '<span class="kiri"></span><span class="kawah"></span>',
      "waning-crescent": '<span class="kiri"></span><span class="elips sabit"></span><span class="kawah"></span>'
    };

    moonFace.innerHTML = parts[phase.type];
    moonButton.setAttribute("aria-label", `Tema Malam — ${phase.name}`);
    moonButton.setAttribute("title", `Malam — ${phase.name}`);
  }

  renderMoonPhase();
  setInterval(renderMoonPhase, 60 * 60 * 1000);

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
  const colors = {
    pagi:  { deep: 0x1e3d2a, mid: 0x3f6e4e, soft: 0x8fb79b },
    siang: { deep: 0x145a78, mid: 0x2388ae, soft: 0x70c7e6 },
    sore:  { deep: 0x49305b, mid: 0xa04f67, soft: 0xe58a78 },
    malam: { deep: 0x202951, mid: 0x4f5b8f, soft: 0xc8c9df }
  };
  let activeColors = colors[document.body.dataset.theme || "pagi"];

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
  const matOuter = new THREE.MeshBasicMaterial({ color: activeColors.deep, wireframe: true, transparent: true, opacity: 0.5 });
  const outer = new THREE.Mesh(geoOuter, matOuter);
  seedGroup.add(outer);

  const geoInner = new THREE.IcosahedronGeometry(1.55, 1);
  const matInner = new THREE.MeshBasicMaterial({ color: activeColors.mid, wireframe: true, transparent: true, opacity: 0.65 });
  const inner = new THREE.Mesh(geoInner, matInner);
  seedGroup.add(inner);

  const geoCore = new THREE.IcosahedronGeometry(0.85, 0);
  const matCore = new THREE.MeshBasicMaterial({ color: activeColors.soft, wireframe: true, transparent: true, opacity: 0.9 });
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
  const particleMat = new THREE.PointsMaterial({ color: activeColors.mid, size: 0.045, transparent: true, opacity: 0.55 });
  const particles = new THREE.Points(particleGeo, particleMat);
  scene.add(particles);

  function applyHeroTheme(theme) {
    activeColors = colors[theme] || colors.pagi;
    matOuter.color.setHex(activeColors.deep);
    matInner.color.setHex(activeColors.mid);
    matCore.color.setHex(activeColors.soft);
    particleMat.color.setHex(activeColors.mid);
  }

  applyHeroTheme(document.body.dataset.theme || "pagi");
  window.addEventListener("akar-theme-change", (event) => applyHeroTheme(event.detail.theme));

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
