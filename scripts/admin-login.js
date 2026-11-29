(function () {
  'use strict';

  const input = document.getElementById('admin-login-input');
  const remember = document.getElementById('admin-remember-device');

  if (!input || !remember) {
    return;
  }

  const key = 'rusdii.admin.login';

  try {
    const saved = window.localStorage.getItem(key);

    if (saved && !input.value) {
      input.value = saved;
      remember.checked = true;
    }
  } catch (error) {
    return;
  }

  remember.addEventListener('change', function () {
    try {
      if (remember.checked && input.value.trim() !== '') {
        window.localStorage.setItem(key, input.value.trim());
      } else {
        window.localStorage.removeItem(key);
      }
    } catch (error) {
    }
  });
})();
