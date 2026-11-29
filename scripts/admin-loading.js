(function () {
  'use strict';

  const panel = document.querySelector('.admin-loading');

  if (!panel) {
    return;
  }

  const fill = document.getElementById('loading-fill');
  const bar = document.getElementById('loading-bar');
  const label = document.getElementById('loading-label');
  const percent = document.getElementById('loading-percent');
  const nextUrl = panel.dataset.nextUrl;
  const messages = [
    'Menghubungkan ke database...',
    'Memuat data booking...',
    'Menyiapkan jadwal barber...',
    'Menyusun ringkasan pembayaran...',
    'Dashboard siap.'
  ];
  let progress = 0;

  const timer = window.setInterval(function () {
    progress = Math.min(100, progress + Math.random() * 14 + 6);

    if (fill) {
      fill.style.width = progress + '%';
    }

    if (percent) {
      percent.textContent = Math.floor(progress) + '%';
    }

    if (bar) {
      bar.setAttribute('aria-valuenow', String(Math.floor(progress)));
    }

    if (label) {
      const index = Math.min(messages.length - 1, Math.floor((progress / 100) * messages.length));
      label.textContent = messages[index];
    }

    if (progress >= 100) {
      window.clearInterval(timer);
      window.setTimeout(function () {
        window.location.href = nextUrl;
      }, 450);
    }
  }, 180);
})();
