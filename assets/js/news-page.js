(() => {
  const filters = document.querySelector('[data-news-filters]');
  if (!filters) return;

  const entries = [...document.querySelectorAll('[data-news-entry]')];
  const years = [...document.querySelectorAll('[data-news-year]')];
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

    years.forEach((year) => {
      const hasVisibleEntry = Boolean(year.querySelector('[data-news-entry]:not(.news-entry-hidden)'));
      year.classList.toggle('news-year-hidden', !hasVisibleEntry);
      // Collapsed older years open automatically when a category filter is chosen.
      if (year instanceof HTMLDetailsElement && selected !== 'all' && hasVisibleEntry) year.open = true;
    });

    if (empty) empty.hidden = visibleCount > 0;
  });
})();
