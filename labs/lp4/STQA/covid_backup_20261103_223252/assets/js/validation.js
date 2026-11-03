// Client-side feedback only; PHP repeats all security-relevant validation.
(() => {
  const forms = document.querySelectorAll('[data-validate-form]');
  const rules = {
    full_name: [/^[\p{L}\p{M}]+(?:[ '\u2019-][\p{L}\p{M}]+)*$/u, 'Use letters, spaces, apostrophes, or hyphens.'],
    email: [/^[A-Z0-9.!#$%&'*+\/= ?^_`{|}~-]+@[A-Z0-9](?:[A-Z0-9-]{0,61}[A-Z0-9])?(?:\.[A-Z0-9](?:[A-Z0-9-]{0,61}[A-Z0-9])?)+$/i, 'Enter an email in the format name@example.com.'],
    phone: [/^[6-9][0-9]{9}$/, 'Enter a 10-digit Indian mobile number beginning with 6-9.'],
    password: [/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,72}$/, 'Use 8-72 characters with uppercase, lowercase, a number, and a symbol.'],
    comment: [/^(?=.{5,1000}$)(?=.*\S)[\s\S]+$/, 'Comment must contain 5-1000 characters and not be blank.']
  };

  forms.forEach((form) => {
    form.addEventListener('submit', (event) => {
      let firstInvalid = null;
      form.querySelectorAll('[data-rule]').forEach((input) => {
        const [pattern, message] = rules[input.dataset.rule] || [];
        let valid = !!pattern && pattern.test(input.value.trim());
        if (input.name === 'confirm_password') {
          valid = input.value === form.querySelector('[name="password"]')?.value;
        }
        if (input.name === 'login_email') valid = rules.email[0].test(input.value.trim());
        const feedback = form.querySelector(`[data-error-for="${input.name}"]`);
        if (!valid) {
          firstInvalid ||= input;
          input.setAttribute('aria-invalid', 'true');
          if (feedback) feedback.textContent = input.name === 'confirm_password' ? 'Passwords do not match.' : (message || 'Check this field.');
        } else {
          input.removeAttribute('aria-invalid');
          if (feedback) feedback.textContent = '';
        }
      });
      if (firstInvalid) {
        event.preventDefault();
        firstInvalid.focus();
      }
    });
  });
})();
