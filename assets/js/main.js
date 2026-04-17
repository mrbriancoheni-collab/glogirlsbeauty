/* Glo Girls Beauty Supply — Main JS */
(function () {
  'use strict';

  /* ── Promo bar close ── */
  const promoClose = document.getElementById('promo-bar') &&
    document.querySelector('.promo-bar__close');
  if (promoClose) {
    promoClose.addEventListener('click', () => {
      document.getElementById('promo-bar').style.display = 'none';
      sessionStorage.setItem('promo_closed', '1');
    });
    if (sessionStorage.getItem('promo_closed')) {
      document.getElementById('promo-bar').style.display = 'none';
    }
  }

  /* ── Sticky header shadow ── */
  const header = document.getElementById('site-header');
  if (header) {
    window.addEventListener('scroll', () => {
      header.classList.toggle('scrolled', window.scrollY > 10);
    }, { passive: true });
  }

  /* ── Search overlay ── */
  const searchToggle = document.getElementById('search-toggle');
  const searchOverlay = document.getElementById('search-overlay');
  const searchClose = document.getElementById('search-close');
  if (searchToggle && searchOverlay) {
    searchToggle.addEventListener('click', () => {
      searchOverlay.classList.add('is-open');
      searchOverlay.setAttribute('aria-hidden', 'false');
      searchOverlay.querySelector('input')?.focus();
    });
    searchClose?.addEventListener('click', closeSearch);
    searchOverlay.addEventListener('click', (e) => {
      if (e.target === searchOverlay) closeSearch();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeSearch();
    });
  }
  function closeSearch() {
    searchOverlay.classList.remove('is-open');
    searchOverlay.setAttribute('aria-hidden', 'true');
  }

  /* ── Mobile drawer ── */
  const mobileToggle = document.getElementById('mobile-menu-toggle');
  const mobileDrawer = document.getElementById('mobile-drawer');
  const mobileOverlay = document.getElementById('mobile-overlay');
  const drawerClose = document.getElementById('mobile-drawer-close');
  if (mobileToggle && mobileDrawer) {
    mobileToggle.addEventListener('click', openDrawer);
    drawerClose?.addEventListener('click', closeDrawer);
    mobileOverlay?.addEventListener('click', closeDrawer);
  }
  function openDrawer() {
    mobileDrawer.classList.add('is-open');
    mobileOverlay?.classList.add('is-visible');
    mobileToggle.classList.add('is-open');
    mobileToggle.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }
  function closeDrawer() {
    mobileDrawer.classList.remove('is-open');
    mobileOverlay?.classList.remove('is-visible');
    mobileToggle.classList.remove('is-open');
    mobileToggle.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  /* ── Copy promo code ── */
  document.querySelectorAll('.copy-code-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const code = btn.dataset.code;
      navigator.clipboard?.writeText(code).then(() => {
        const original = btn.textContent;
        btn.textContent = 'Copied!';
        btn.classList.add('copied');
        setTimeout(() => {
          btn.textContent = original;
          btn.classList.remove('copied');
        }, 2000);
      });
    });
  });

  /* ── Add to cart (AJAX) ── */
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-atc[data-product-id]');
    if (!btn) return;
    e.preventDefault();
    const id = btn.dataset.productId;
    if (!id || !window.glogirls) return;
    btn.disabled = true;
    btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>';

    fetch(window.glogirls.ajaxUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({
        action: 'woocommerce_ajax_add_to_cart',
        product_id: id,
        quantity: 1,
        nonce: window.glogirls.nonce,
      }),
    })
      .then((r) => r.json())
      .then((data) => {
        if (data.fragments) updateCartFragments(data.fragments);
        showToast('Added to cart! 🛍️');
      })
      .catch(() => showToast('Could not add to cart.'))
      .finally(() => {
        setTimeout(() => {
          btn.disabled = false;
          btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>';
        }, 2000);
      });
  });

  function updateCartFragments(fragments) {
    Object.keys(fragments).forEach((selector) => {
      document.querySelectorAll(selector).forEach((el) => {
        el.outerHTML = fragments[selector];
      });
    });
  }

  /* ── Toast notification ── */
  function showToast(message) {
    let toast = document.getElementById('glo-toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'glo-toast';
      toast.style.cssText =
        'position:fixed;bottom:24px;right:24px;background:linear-gradient(135deg,#581C87,#EC4899);color:#fff;' +
        'padding:14px 24px;border-radius:50px;font-weight:700;font-size:.9rem;z-index:9999;' +
        'transform:translateY(80px);opacity:0;transition:all .3s ease;box-shadow:0 8px 30px rgba(124,58,237,.4);';
      document.body.appendChild(toast);
    }
    toast.textContent = message;
    requestAnimationFrame(() => {
      toast.style.transform = 'translateY(0)';
      toast.style.opacity = '1';
    });
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => {
      toast.style.transform = 'translateY(80px)';
      toast.style.opacity = '0';
    }, 3000);
  }

  /* ── Newsletter form ── */
  const nlForm = document.getElementById('newsletter-form');
  if (nlForm) {
    nlForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const email = nlForm.querySelector('input[type="email"]').value.trim();
      const msg = nlForm.querySelector('.newsletter-form__msg');
      if (!email || !window.glogirls) return;
      const btn = nlForm.querySelector('button[type="submit"]');
      const original = btn.textContent;
      btn.textContent = 'Subscribing…';
      btn.disabled = true;
      fetch(window.glogirls.ajaxUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ action: 'glogirls_newsletter', email, nonce: window.glogirls.nonce }),
      })
        .then((r) => r.json())
        .then((data) => { msg.textContent = data.data?.message || (data.success ? 'Thank you! ✨' : 'Please try again.'); })
        .catch(() => { msg.textContent = 'Something went wrong. Please try again.'; })
        .finally(() => { btn.textContent = original; btn.disabled = false; });
    });
  }

  /* ── Hero sparkle particles ── */
  const particleContainer = document.getElementById('hero-particles');
  if (particleContainer) {
    for (let i = 0; i < 20; i++) {
      const p = document.createElement('span');
      p.textContent = '✦';
      p.style.cssText =
        `position:absolute;color:rgba(255,255,255,${(Math.random() * .4 + .1).toFixed(2)});` +
        `font-size:${(Math.random() * 14 + 6).toFixed(0)}px;` +
        `left:${(Math.random() * 100).toFixed(1)}%;top:${(Math.random() * 100).toFixed(1)}%;` +
        `animation:sparkle-pulse ${(Math.random() * 3 + 1.5).toFixed(1)}s ease-in-out ${(Math.random() * 2).toFixed(1)}s infinite;`;
      particleContainer.appendChild(p);
    }
  }

  /* ── Scroll reveal ── */
  if ('IntersectionObserver' in window) {
    const revealEls = document.querySelectorAll(
      '.product-card,.testimonial-card,.why-card,.bento-card,.blog-card,.category-chip'
    );
    const io = new IntersectionObserver(
      (entries) => entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
          io.unobserve(entry.target);
        }
      }),
      { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
    );
    revealEls.forEach((el) => {
      el.style.cssText += 'opacity:0;transform:translateY(20px);transition:opacity .5s ease,transform .5s ease;';
      io.observe(el);
    });
  }

})();
