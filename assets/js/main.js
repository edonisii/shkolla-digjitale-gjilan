/* ============================================================
 * Shkolla Digjitale Gjilan — front-end JS
 * Mobile nav + scroll reveals + counters + parallax + ripple
 * ============================================================ */

document.addEventListener('DOMContentLoaded', () => {

  /* ---------- Mobile nav ---------- */
  const btn  = document.getElementById('mobileMenuBtn');
  const menu = document.getElementById('mobileMenu');
  if (btn && menu) {
    btn.addEventListener('click', () => {
      menu.classList.toggle('hidden');
      btn.classList.toggle('is-open');
    });
  }

  /* ---------- Sticky header shadow on scroll ---------- */
  const header = document.querySelector('header.sticky');
  if (header) {
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------- Reveal on scroll (supports .reveal + [data-reveal]) ---------- */
  const revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        revealObserver.unobserve(entry.target);
      });
    },
    { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
  );
  document.querySelectorAll('.reveal, [data-reveal]').forEach((el) => {
    // Stagger children inside a [data-reveal-group]
    const parent = el.closest('[data-reveal-group]');
    if (parent && !el.style.transitionDelay) {
      const siblings = Array.from(parent.querySelectorAll('[data-reveal]'));
      const i = siblings.indexOf(el);
      if (i > -1) el.style.transitionDelay = (i * 90) + 'ms';
    }
    revealObserver.observe(el);
  });

  /* ---------- Animated counters ---------- */
  const counters = document.querySelectorAll('[data-counter]');
  const counterObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el       = entry.target;
        const target   = parseInt(el.dataset.counter, 10);
        const suffix   = el.dataset.suffix || '';
        const duration = parseInt(el.dataset.duration, 10) || 1400;
        const t0       = performance.now();
        const ease     = (t) => 1 - Math.pow(1 - t, 3); // ease-out-cubic
        const tick = (now) => {
          const p = Math.min(1, (now - t0) / duration);
          el.textContent = Math.round(target * ease(p)) + suffix;
          if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
        counterObserver.unobserve(el);
      });
    },
    { threshold: 0.4 }
  );
  counters.forEach((el) => counterObserver.observe(el));

  /* ---------- Ripple effect on buttons with [data-ripple] ---------- */
  document.querySelectorAll('[data-ripple]').forEach((el) => {
    el.addEventListener('click', (e) => {
      const rect = el.getBoundingClientRect();
      const ripple = document.createElement('span');
      const size = Math.max(rect.width, rect.height);
      ripple.className = 'ripple';
      ripple.style.width = ripple.style.height = size + 'px';
      ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
      ripple.style.top  = (e.clientY - rect.top  - size / 2) + 'px';
      el.appendChild(ripple);
      setTimeout(() => ripple.remove(), 700);
    });
  });

  /* ---------- Parallax for [data-parallax] (subtle, mouse-driven) ---------- */
  const parallaxEls = document.querySelectorAll('[data-parallax]');
  if (parallaxEls.length && window.matchMedia('(hover: hover)').matches) {
    window.addEventListener('mousemove', (e) => {
      const x = (e.clientX / window.innerWidth  - 0.5) * 2;
      const y = (e.clientY / window.innerHeight - 0.5) * 2;
      parallaxEls.forEach((el) => {
        const depth = parseFloat(el.dataset.parallax) || 10;
        el.style.transform = `translate(${x * depth}px, ${y * depth}px)`;
      });
    }, { passive: true });
  }
});
