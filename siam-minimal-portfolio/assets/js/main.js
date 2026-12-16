(() => {
  const root = document.documentElement;
  const themeToggle = document.getElementById('themeToggle');
  const mobileBtn = document.getElementById('mobileMenuBtn');
  const mobileDrawer = document.getElementById('mobileNavDrawer');
  const copyBtn = document.getElementById('copyEmailBtn');
  const copyText = document.getElementById('copyEmailText');

  const savedTheme = localStorage.getItem('siam-wp-theme');
  if (savedTheme === 'dark' || savedTheme === 'light') {
    root.setAttribute('data-theme', savedTheme);
  } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
    root.setAttribute('data-theme', 'dark');
  }

  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      localStorage.setItem('siam-wp-theme', next);
    });
  }

  if (mobileBtn && mobileDrawer) {
    mobileBtn.addEventListener('click', () => {
      const open = mobileDrawer.classList.toggle('is-open');
      mobileBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  document.querySelectorAll('.print-trigger').forEach((btn) => {
    btn.addEventListener('click', () => {
      window.print();
    });
  });

  if (copyBtn && copyText) {
    const email = copyBtn.getAttribute('data-email') || '';
    copyBtn.addEventListener('click', async () => {
      if (!email) return;
      try {
        await navigator.clipboard.writeText(email);
        copyText.textContent = 'Copied!';
        setTimeout(() => {
          copyText.textContent = email;
        }, 1800);
      } catch {
        window.location.href = `mailto:${email}`;
      }
    });
  }
})();
