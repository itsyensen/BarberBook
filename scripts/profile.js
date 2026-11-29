/* ============================================================
   BarberBook Rusdi - Member settings
   ============================================================ */

(function () {
  'use strict';

  const passwordForm = document.getElementById('password-form');

  if (!passwordForm) {
    return;
  }

  const newPassword = passwordForm.querySelector('input[name="new_password"]');
  const confirmPassword = passwordForm.querySelector('input[name="confirm_password"]');
  const error = document.getElementById('password-error');

  const checkPasswords = function () {
    if (!newPassword || !confirmPassword || !error) {
      return true;
    }

    const mismatch = newPassword.value !== '' && confirmPassword.value !== '' && newPassword.value !== confirmPassword.value;
    error.hidden = !mismatch;

    return !mismatch;
  };

  passwordForm.addEventListener('submit', function (event) {
    if (!checkPasswords()) {
      event.preventDefault();
      if (confirmPassword) {
        confirmPassword.focus();
      }
    }
  });

  [newPassword, confirmPassword].forEach(function (input) {
    if (input) {
      input.addEventListener('input', checkPasswords);
    }
  });
})();
