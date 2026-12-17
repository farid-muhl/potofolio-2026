(() => {
  'use strict';

  /* =========================================
     ENABLE JAVASCRIPT
  ========================================= */

  document.documentElement.classList.add('js-enabled');

  const $ = (selector, context = document) =>
    context.querySelector(selector);

  const $$ = (selector, context = document) =>
    Array.from(context.querySelectorAll(selector));


  /* =========================================
     PROGRESS BAR
  ========================================= */

  const bar = $('#progressBar');

  const onScroll = () => {
    const height =
      document.documentElement.scrollHeight - window.innerHeight;

    if (bar) {
      const progress = height > 0
        ? (window.scrollY / height) * 100
        : 0;

      bar.style.width = progress + '%';
    }
  };

  window.addEventListener('scroll', onScroll, {
    passive: true
  });

  window.addEventListener('resize', onScroll);

  onScroll();


  /* =========================================
     MOBILE NAVIGATION
  ========================================= */

  const toggle = $('#menuToggle');
  const nav = $('#nav');

  if (toggle && nav) {

    toggle.addEventListener('click', () => {
      const isOpen = nav.classList.toggle('open');

      toggle.setAttribute(
        'aria-expanded',
        String(isOpen)
      );
    });

    $$('a', nav).forEach(link => {

      link.addEventListener('click', () => {
        nav.classList.remove('open');

        toggle.setAttribute(
          'aria-expanded',
          'false'
        );
      });

    });

    document.addEventListener('click', event => {

      if (
        nav.classList.contains('open') &&
        !nav.contains(event.target) &&
        !toggle.contains(event.target)
      ) {
        nav.classList.remove('open');

        toggle.setAttribute(
          'aria-expanded',
          'false'
        );
      }

    });

  }


  /* =========================================
     REVEAL ANIMATION
  ========================================= */

  const items = $$('.reveal');

  if ('IntersectionObserver' in window) {

    const observer = new IntersectionObserver(
      (entries, observer) => {

        entries.forEach(entry => {

          if (entry.isIntersecting) {

            entry.target.classList.add('visible');

            observer.unobserve(entry.target);

          }

        });

      },
      {
        threshold: 0.08,
        rootMargin: '0px 0px 30px 0px'
      }
    );

    items.forEach(element => {
      observer.observe(element);
    });

  } else {

    items.forEach(element => {
      element.classList.add('visible');
    });

  }


  /* =========================================
     REVEAL BACKUP
     Mencegah konten tersembunyi terlalu lama
  ========================================= */

  setTimeout(() => {

    items.forEach(element => {

      const rect = element.getBoundingClientRect();

      if (
        rect.top < window.innerHeight + 100 &&
        rect.bottom > -100
      ) {
        element.classList.add('visible');
      }

    });

  }, 1500);


  /* =========================================
     ACTIVE NAVIGATION
  ========================================= */

  const links = $$('#nav a[href^="#"]');

  const sections = links
    .map(link => $(link.getAttribute('href')))
    .filter(Boolean);

  if (
    'IntersectionObserver' in window &&
    sections.length
  ) {

    const spy = new IntersectionObserver(
      entries => {

        entries.forEach(entry => {

          if (entry.isIntersecting) {

            links.forEach(link => {

              const isActive =
                link.getAttribute('href') ===
                '#' + entry.target.id;

              link.classList.toggle(
                'active',
                isActive
              );

            });

          }

        });

      },
      {
        rootMargin: '-45% 0px -50% 0px'
      }
    );

    sections.forEach(section => {
      spy.observe(section);
    });

  }


  /* =========================================
     CONTACT FORM URL CLEANUP
  ========================================= */

  if (
    window.location.search.includes('status=') &&
    window.history.replaceState
  ) {

    const cleanURL =
      window.location.pathname +
      window.location.hash;

    window.history.replaceState(
      null,
      '',
      cleanURL
    );

  }


  /* =========================================
     INITIALIZE
  ========================================= */

  window.addEventListener('load', () => {

    onScroll();

  });

})();