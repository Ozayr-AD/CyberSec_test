(() => {
  const nav = document.querySelector('.lab-nav');
  const toggle = nav?.querySelector('.nav-toggle');
  const links = nav?.querySelector('.lab-nav-links');
  if (!nav || !toggle || !links) return;

  const mobileQuery = window.matchMedia('(max-width: 760px)');

  const setOpen = (open) => {
    nav.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open
      ? (toggle.dataset.labelClose || 'Close navigation menu')
      : (toggle.dataset.labelOpen || 'Open navigation menu'));
  };

  nav.classList.add('is-enhanced');
  toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));

  links.addEventListener('click', (event) => {
    const summary = event.target.closest('.nav-dropdown > summary');
    if (summary) {
      const clickedDropdown = summary.parentElement;
      nav.querySelectorAll('.nav-dropdown[open]').forEach((dropdown) => {
        if (dropdown !== clickedDropdown) dropdown.open = false;
      });
    } else if (event.target.closest('a') && mobileQuery.matches) {
      setOpen(false);
    }
  });

  document.addEventListener('click', (event) => {
    if (!event.target.closest('.nav-dropdown')) {
      nav.querySelectorAll('.nav-dropdown[open]').forEach((dropdown) => { dropdown.open = false; });
    }
    if (mobileQuery.matches && nav.classList.contains('is-open') && !nav.contains(event.target)) {
      setOpen(false);
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const openDropdown = [...nav.querySelectorAll('.nav-dropdown[open]')].pop();
    if (openDropdown) {
      openDropdown.open = false;
      openDropdown.querySelector('summary').focus();
    } else if (nav.classList.contains('is-open')) {
      setOpen(false);
      toggle.focus();
    }
  });

  mobileQuery.addEventListener('change', (event) => {
    setOpen(false);
    if (!event.matches) nav.querySelectorAll('.nav-dropdown').forEach((dropdown) => { dropdown.open = false; });
  });
})();
