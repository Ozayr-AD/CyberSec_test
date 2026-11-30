(() => {
  const widget = document.querySelector('[data-news-widget]');
  if (!widget) return;

  const toggle = widget.querySelector('.news-widget-toggle');
  const panel = widget.querySelector('.news-widget-panel');
  const close = widget.querySelector('.news-widget-close');

  if (!(toggle instanceof HTMLButtonElement) || !(panel instanceof HTMLElement) || !(close instanceof HTMLButtonElement)) {
    return;
  }

  const setOpen = (open, returnFocus = false) => {
    panel.hidden = !open;
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open
      ? (toggle.dataset.labelClose || 'Close latest news')
      : (toggle.dataset.labelOpen || 'Open latest news'));
    if (open) {
      widget.classList.add('has-opened');
      close.focus();
    }
    else if (returnFocus) toggle.focus();
  };

  toggle.addEventListener('click', () => {
    setOpen(panel.hidden);
  });
  close.addEventListener('click', () => setOpen(false, true));

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !panel.hidden) {
      setOpen(false, true);
    }
  });

  document.addEventListener('click', (event) => {
    if (!panel.hidden && event.target instanceof Node && !widget.contains(event.target)) {
      setOpen(false);
    }
  });
})();
