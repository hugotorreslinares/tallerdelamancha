// Tinta Brava — interacciones básicas
(function () {
  'use strict';

  // Menú móvil
  const navToggle = document.getElementById('nav-toggle');
  const nav = document.getElementById('primary-nav');
  if (navToggle && nav) {
    const isMobile = window.matchMedia('(max-width: 1100px)');
    const setOpen = (open) => {
      navToggle.setAttribute('aria-expanded', String(open));
      nav.classList.toggle('is-open', open);
      document.body.style.overflow = open ? 'hidden' : '';
    };
    navToggle.addEventListener('click', () => {
      setOpen(navToggle.getAttribute('aria-expanded') !== 'true');
    });
    // cerrar al hacer click en un enlace
    nav.querySelectorAll('a').forEach(a => {
      a.addEventListener('click', () => {
        if (isMobile.matches) setOpen(false);
      });
    });
    // Escape cierra y devuelve el foco al botón
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        setOpen(false);
        navToggle.focus();
      }
    });
  }

  // Header scroll
  const header = document.getElementById('site-header');
  if (header) {
    let last = 0;
    window.addEventListener('scroll', () => {
      const y = window.scrollY;
      header.classList.toggle('is-scrolled', y > 8);
      last = y;
    }, { passive: true });
  }

  // FAQ
  document.querySelectorAll('.faq-item').forEach(item => {
    const btn = item.querySelector('.faq-q');
    if (!btn) return;
    btn.addEventListener('click', () => {
      const open = item.getAttribute('aria-expanded') === 'true';
      item.setAttribute('aria-expanded', String(!open));
      btn.setAttribute('aria-expanded', String(!open));
    });
  });

  // Filtros de catálogo (el enlace /kits/#serigrafia llega ya filtrado)
  const filterButtons = document.querySelectorAll('.kit-filter');
  const applyFilter = (btn) => {
    filterButtons.forEach(b => b.setAttribute('aria-pressed', String(b === btn)));
    const filter = btn.dataset.filter;
    document.querySelectorAll('[data-cat]').forEach(card => {
      card.style.display = (filter === 'all' || card.dataset.cat === filter) ? '' : 'none';
    });
  };
  filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      applyFilter(btn);
      history.replaceState(null, '', btn.dataset.filter === 'all' ? location.pathname : '#' + btn.dataset.filter);
    });
  });
  const fromHash = Array.from(filterButtons).find(b => b.dataset.filter === location.hash.slice(1));
  if (fromHash) applyFilter(fromHash);

  // Modo oscuro
  const themeToggle = document.getElementById('theme-toggle');
  if (themeToggle) {
    const STORAGE_KEY = 'tinta-brava-theme';
    const media = window.matchMedia('(prefers-color-scheme: dark)');

    const effectiveTheme = () => {
      const explicit = document.documentElement.getAttribute('data-theme');
      if (explicit === 'light' || explicit === 'dark') return explicit;
      return media.matches ? 'dark' : 'light';
    };

    const syncIcon = () => {
      themeToggle.classList.toggle('is-dark', effectiveTheme() === 'dark');
    };

    syncIcon();
    media.addEventListener('change', () => {
      if (!localStorage.getItem(STORAGE_KEY)) syncIcon();
    });

    themeToggle.addEventListener('click', () => {
      const next = effectiveTheme() === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      try {
        localStorage.setItem(STORAGE_KEY, next);
      } catch (e) {}
      syncIcon();
    });
  }

  // Galería producto: la miniatura cambia la imagen principal
  const galleryImg = document.querySelector('#gallery-main img');
  document.querySelectorAll('.gallery-thumb').forEach(thumb => {
    thumb.addEventListener('click', () => {
      thumb.parentElement.querySelectorAll('.gallery-thumb').forEach(t => t.setAttribute('aria-current', 'false'));
      thumb.setAttribute('aria-current', 'true');
      if (galleryImg && thumb.dataset.src) {
        galleryImg.src = thumb.dataset.src;
        if (thumb.dataset.srcset) galleryImg.srcset = thumb.dataset.srcset;
        else galleryImg.removeAttribute('srcset');
      }
    });
  });

  // Barra de compra fija (móvil): se oculta mientras el botón principal está a la vista
  const sticky = document.getElementById('product-sticky');
  const mainCta = document.getElementById('product-cta');
  if (sticky && mainCta && 'IntersectionObserver' in window) {
    new IntersectionObserver(([entry]) => {
      sticky.classList.toggle('is-hidden', entry.isIntersecting);
    }).observe(mainCta);
  }
})();
