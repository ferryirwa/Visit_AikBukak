// ==========================================================
// NAVBAR AUTO HIDE / SHOW ON SCROLL
// ==========================================================
(function () {
  const header = document.querySelector('.site-header');
  if (!header) return;
  let lastY = window.scrollY, ticking = false;
  const HIDE_AFTER = 120, SHOW_ON_TOP = 40;

  function updateNav() {
    const y = window.scrollY;
    const mobileMenu = document.getElementById('mobileMenu');
    if (mobileMenu && mobileMenu.classList.contains('open')) {
      header.classList.add('force-show');
      header.classList.remove('nav-hidden');
      ticking = false; return;
    }
    header.classList.remove('force-show');

    if (y < SHOW_ON_TOP) {
      header.classList.remove('nav-hidden', 'scrolled');
      lastY = y; ticking = false; return;
    }
    header.classList.toggle('scrolled', y > 40);
    const goingDown = y > lastY + 4;
    const goingUp   = y < lastY - 4;
    if (goingDown && y > HIDE_AFTER) header.classList.add('nav-hidden');
    else if (goingUp) header.classList.remove('nav-hidden');
    lastY = y; ticking = false;
  }

  window.addEventListener('scroll', () => {
    if (!ticking) { requestAnimationFrame(updateNav); ticking = true; }
  }, { passive: true });

  const mobileMenu = document.getElementById('mobileMenu');
  if (mobileMenu) {
    mobileMenu.querySelectorAll('a').forEach(a =>
      a.addEventListener('click', () => mobileMenu.classList.remove('open'))
    );
  }
})();

// ==========================================================
// REVEAL ON SCROLL
// ==========================================================
const io = new IntersectionObserver(entries => {
  entries.forEach(en => {
    if (en.isIntersecting) {
      en.target.classList.add('in');
      io.unobserve(en.target);
    }
  });
}, { threshold: 0.12 });

document.querySelectorAll('.reveal').forEach(el => io.observe(el));

// Native scrolling supports touch swipes and keyboard navigation on small screens.
document.querySelectorAll('[data-rail-target]').forEach(button => {
  const rail = document.getElementById(button.dataset.railTarget);
  if (!rail) return;
  const update = () => {
    const atStart = rail.scrollLeft <= 2;
    const atEnd = rail.scrollLeft + rail.clientWidth >= rail.scrollWidth - 2;
    button.disabled = Number(button.dataset.direction) < 0 ? atStart : atEnd;
  };
  button.addEventListener('click', () => {
    const card = rail.querySelector('.browse-card');
    if (!card) return;
    const gap = parseFloat(getComputedStyle(rail).columnGap) || 0;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    rail.scrollBy({
      left: Number(button.dataset.direction) * (card.getBoundingClientRect().width + gap),
      behavior: reducedMotion ? 'auto' : 'smooth'
    });
  });
  rail.addEventListener('scroll', update, { passive: true });
  window.addEventListener('resize', update);
  update();
});

// ==========================================================
// 3D TILT RINGAN (kartu, guide, stat) — smooth
// ==========================================================
document.querySelectorAll('.card-aik, .travel-card, .guide-card, .fan-card, .deal-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const r = card.getBoundingClientRect();
    const x = (e.clientX - r.left) / r.width - 0.5;
    const y = (e.clientY - r.top) / r.height - 0.5;
    card.style.transform =
      `perspective(900px) rotateY(${x * 8}deg) rotateX(${-y * 8}deg) translateY(-6px) scale(1.02)`;
  });
  card.addEventListener('mouseleave', () => {
    card.style.transform = '';
  });
});
