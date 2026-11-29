/* ============================================================
   BarberBook Rusdi - Shared interactions
   ============================================================ */

(function () {
  'use strict';

  /* ---------------- Mobile navigation ---------------- */

  const navToggle = document.querySelector('.nav-toggle');
  const mainNav = document.getElementById('main-nav');

  if (navToggle && mainNav) {
    const closeNav = function () {
      mainNav.classList.remove('is-open');
      navToggle.setAttribute('aria-expanded', 'false');
    };

    navToggle.addEventListener('click', function () {
      const isOpen = mainNav.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    mainNav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', closeNav);
    });

    document.addEventListener('click', function (event) {
      if (!mainNav.classList.contains('is-open')) {
        return;
      }

      if (!mainNav.contains(event.target) && !navToggle.contains(event.target)) {
        closeNav();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeNav();
      }
    });
  }

  /* ---------------- Section scroll spy ---------------- */

  const onePage = document.querySelector('.one-page');

  if (onePage) {
    const sectionLinks = Array.prototype.slice.call(document.querySelectorAll('.main-nav a[data-section]'));
    const sectionTargets = sectionLinks
      .map(function (link) {
        return document.getElementById(link.dataset.section);
      })
      .filter(function (target) {
        return target !== null;
      });

    const setActiveSection = function (id) {
      sectionLinks.forEach(function (link) {
        link.classList.toggle('active', link.dataset.section === id);
      });
    };

    const syncActiveSection = function () {
      const header = document.getElementById('site-header');
      const offset = (header ? header.offsetHeight : 104) + 32;
      let current = sectionTargets.length > 0 ? sectionTargets[0].id : '';

      sectionTargets.forEach(function (target) {
        if (target.getBoundingClientRect().top <= offset) {
          current = target.id;
        }
      });

      if (current !== '') {
        setActiveSection(current);
      }
    };

    window.addEventListener('scroll', syncActiveSection, { passive: true });
    window.addEventListener('resize', syncActiveSection);
    syncActiveSection();
  }

  /* ---------------- Toasts ---------------- */

  document.querySelectorAll('[data-toast]').forEach(function (toast) {
    const closeButton = toast.querySelector('[data-toast-close]');
    let hideTimer = window.setTimeout(hideToast, 5200);

    function hideToast() {
      window.clearTimeout(hideTimer);
      toast.classList.add('is-hiding');
      window.setTimeout(function () {
        toast.remove();
      }, 240);
    }

    if (closeButton) {
      closeButton.addEventListener('click', hideToast);
    }

    toast.addEventListener('mouseenter', function () {
      window.clearTimeout(hideTimer);
    });

    toast.addEventListener('mouseleave', function () {
      hideTimer = window.setTimeout(hideToast, 2400);
    });
  });

  /* ---------------- Confirmation prompts ---------------- */

  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      const message = form.getAttribute('data-confirm');

      if (message && !window.confirm(message)) {
        event.preventDefault();
      }
    });
  });

  /* ---------------- Barber choice showcase ---------------- */

  const barberStage = document.querySelector('.barber-showcase');

  if (barberStage) {
    const image = document.getElementById('barber-image');
    const number = document.getElementById('barber-number');
    const name = document.getElementById('barber-preview-name');
    const role = document.getElementById('barber-preview-role');
    const rating = document.getElementById('barber-preview-rating');
    const experience = document.getElementById('barber-preview-experience');
    const link = document.getElementById('barber-preview-link');
    const profileLink = document.getElementById('barber-preview-profile');
    const linkName = document.getElementById('barber-preview-link-name');
    const items = document.querySelectorAll('.barber-item');

    const activateBarber = function (item) {
      items.forEach(function (entry) {
        entry.classList.toggle('active', entry === item);
      });

      if (image && item.dataset.photo) {
        image.style.opacity = '0.35';
        const nextImage = new Image();
        nextImage.onload = function () {
          image.src = item.dataset.photo;
          image.style.opacity = '1';
        };
        nextImage.onerror = function () {
          image.style.opacity = '1';
        };
        nextImage.src = item.dataset.photo;
      }

      if (number && item.dataset.number) {
        number.textContent = item.dataset.number;
      }

      if (name && item.dataset.name) {
        name.textContent = item.dataset.name;
      }

      if (role && item.dataset.role) {
        role.textContent = item.dataset.role + ' • ' + (item.dataset.specialty || '');
      }

      if (rating && item.dataset.rating) {
        rating.textContent = item.dataset.rating;
      }

      if (experience && item.dataset.experience) {
        experience.textContent = item.dataset.experience;
      }

      if (link && item.dataset.link) {
        link.href = item.dataset.link;
      }

      if (profileLink && item.dataset.profile) {
        profileLink.href = item.dataset.profile;
      }

      if (linkName && item.dataset.name) {
        linkName.textContent = item.dataset.name;
      }
    };

    items.forEach(function (item) {
      item.addEventListener('mouseenter', function () {
        activateBarber(item);
      });

      item.addEventListener('focus', function () {
        activateBarber(item);
      });
    });
  }

  /* ---------------- Location search ---------------- */

  const streetInput = document.getElementById('search-street');
  const cityInput = document.getElementById('search-city');
  const locationGrid = document.getElementById('location-grid');
  const locationEmpty = document.getElementById('location-empty');

  if (locationGrid && (streetInput || cityInput)) {
    const cards = Array.prototype.slice.call(locationGrid.querySelectorAll('.location-card'));

    const filterLocations = function () {
      const street = (streetInput ? streetInput.value : '').toLowerCase().trim();
      const city = (cityInput ? cityInput.value : '').toLowerCase().trim();
      let visible = 0;

      cards.forEach(function (card) {
        const matchesStreet = street === '' || (card.dataset.street || '').includes(street);
        const matchesCity = city === '' || (card.dataset.city || '').includes(city);
        const show = matchesStreet && matchesCity;

        card.hidden = !show;
        if (show) {
          visible += 1;
        }
      });

      if (locationEmpty) {
        locationEmpty.hidden = visible !== 0;
      }
    };

    if (streetInput) {
      streetInput.addEventListener('input', filterLocations);
    }

    if (cityInput) {
      cityInput.addEventListener('input', filterLocations);
    }
  }

  /* ---------------- Dialogs ---------------- */

  const closeDialog = function (dialog) {
    if (dialog && typeof dialog.close === 'function' && dialog.open) {
      dialog.close();
    }
  };

  document.querySelectorAll('[data-open]').forEach(function (button) {
    button.addEventListener('click', function () {
      const target = document.getElementById(button.dataset.open);

      if (target && typeof target.showModal === 'function') {
        target.showModal();
        document.body.classList.add('no-scroll');
      }
    });
  });

  document.querySelectorAll('[data-close-modal]').forEach(function (button) {
    button.addEventListener('click', function () {
      closeDialog(button.closest('dialog'));
    });
  });

  document.querySelectorAll('dialog').forEach(function (dialog) {
    dialog.addEventListener('close', function () {
      if (!document.querySelector('dialog[open]')) {
        document.body.classList.remove('no-scroll');
      }
    });

    dialog.addEventListener('click', function (event) {
      if (event.target === dialog) {
        closeDialog(dialog);
      }
    });
  });

  document.querySelectorAll('dialog[data-autoopen]').forEach(function (dialog) {
    if (typeof dialog.showModal === 'function') {
      dialog.showModal();
      document.body.classList.add('no-scroll');
    }
  });
})();
