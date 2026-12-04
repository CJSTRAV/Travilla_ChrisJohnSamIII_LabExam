(function () {
  // show / hide password
  document.querySelectorAll('[data-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.dataset.toggle);
      var hidden = input.type === 'password';
      input.type = hidden ? 'text' : 'password';
      btn.textContent = hidden ? 'hide' : 'show';
    });
  });

  var form = document.querySelector('form[data-form]');
  if (!form) return;
  var isRegister = form.dataset.form === 'register';
  var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  function setError(input, text) {
    var field = input.closest('.field');
    var old = field.querySelector('.msg');
    if (old) old.remove();
    field.classList.toggle('bad', !!text);
    var hint = field.querySelector('.hint');
    if (hint) hint.hidden = !!text;
    if (text) {
      var p = document.createElement('p');
      p.className = 'msg';
      p.setAttribute('role', 'alert');
      p.textContent = text;
      field.appendChild(p);
    }
    return !text;
  }

  var rules = {
    name: function (v) { return v.trim() ? '' : 'name is required'; },
    email: function (v) {
      if (!v.trim()) return 'email is required';
      return emailRe.test(v.trim()) ? '' : 'enter a valid email';
    },
    password: function (v) {
      if (!v) return 'password is required';
      if (!isRegister) return '';
      if (v.length < 8) return 'at least 8 characters';
      if (!/[A-Za-z]/.test(v) || !/\d/.test(v)) return 'include a letter and a number';
      return '';
    },
    confirm: function (v) {
      if (!v) return 'confirm your password';
      return v === form.elements.password.value ? '' : "passwords don't match";
    }
  };

  function check(name) {
    var input = form.elements[name];
    if (!input || !rules[name]) return true;
    return setError(input, rules[name](input.value));
  }

  Object.keys(rules).forEach(function (name) {
    var input = form.elements[name];
    if (input) input.addEventListener('blur', function () { check(name); });
  });

  form.addEventListener('submit', function (ev) {
    var ok = true;
    Object.keys(rules).forEach(function (name) { if (!check(name)) ok = false; });
    if (!ok) {
      ev.preventDefault();
      var first = form.querySelector('.bad input');
      if (first) first.focus();
    }
  });
})();
