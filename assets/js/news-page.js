(() => {
  const filters = document.querySelector('[data-news-filters]');
  if (!filters) return;

  const entries = [...document.querySelectorAll('[data-news-entry]')];
  const groups = [...document.querySelectorAll('.news-year-group')];
  const empty = document.querySelector('[data-news-empty]');

  filters.addEventListener('click', (event) => {
    const button = event.target.closest('[data-news-filter]');
    if (!button) return;

    const selected = button.dataset.newsFilter;
    let visibleCount = 0;

    filters.querySelectorAll('[data-news-filter]').forEach((pill) => {
      const active = pill === button;
      pill.classList.toggle('is-active', active);
      pill.setAttribute('aria-pressed', String(active));
    });

    entries.forEach((entry) => {
      const visible = selected === 'all' || entry.dataset.category === selected;
      entry.classList.toggle('news-entry-hidden', !visible);
      if (visible) visibleCount += 1;
    });

    groups.forEach((group) => {
      const hasVisibleEntry = group.querySelector('[data-news-entry]:not(.news-entry-hidden)');
      group.classList.toggle('news-year-hidden', !hasVisibleEntry);
    });

    if (empty) empty.hidden = visibleCount > 0;
  });
})();
