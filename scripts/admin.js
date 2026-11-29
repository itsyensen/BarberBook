(function () {
  'use strict';

  const toggle = document.querySelector('.admin-menu-toggle');
  const sidebar = document.getElementById('admin-sidebar');

  if (toggle && sidebar) {
    const closeSidebar = function () {
      sidebar.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', function () {
      const isOpen = sidebar.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    sidebar.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', closeSidebar);
    });

    document.addEventListener('click', function (event) {
      if (!sidebar.classList.contains('is-open')) {
        return;
      }

      if (!sidebar.contains(event.target) && !toggle.contains(event.target)) {
        closeSidebar();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeSidebar();
      }
    });
  }


  const searchInput = document.querySelector('[data-admin-search]');

  if (searchInput) {
    const rows = Array.prototype.slice
      .call(document.querySelectorAll('.admin-table tbody tr'))
      .filter(function (row) {
        return !row.querySelector('.table-empty');
      });

    searchInput.addEventListener('input', function () {
      const term = searchInput.value.trim().toLowerCase();

      rows.forEach(function (row) {
        row.hidden = term !== '' && row.textContent.toLowerCase().indexOf(term) === -1;
      });
    });
  }


  const bookingSelect = document.getElementById('payment-booking-select');
  const amountInput = document.getElementById('payment-amount');

  if (bookingSelect && amountInput) {
    bookingSelect.addEventListener('change', function () {
      const option = bookingSelect.options[bookingSelect.selectedIndex];

      if (option && option.dataset.amount) {
        amountInput.value = option.dataset.amount;
      }
    });
  }


  const rowMenus = Array.prototype.slice.call(document.querySelectorAll('.row-menu'));

  if (rowMenus.length > 0) {
    const closeMenus = function (except) {
      rowMenus.forEach(function (menu) {
        if (menu !== except) {
          menu.open = false;
        }
      });
    };

    rowMenus.forEach(function (menu) {
      menu.addEventListener('toggle', function () {
        if (menu.open) {
          closeMenus(menu);
        }
      });

      menu.querySelectorAll('[data-open]').forEach(function (button) {
        button.addEventListener('click', function () {
          closeMenus();
        });
      });
    });

    document.addEventListener('click', function (event) {
      rowMenus.forEach(function (menu) {
        if (menu.open && !menu.contains(event.target)) {
          menu.open = false;
        }
      });
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeMenus();
      }
    });
  }
})();
