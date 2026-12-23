(() => {
  const controls = document.querySelector('[data-news-controls]');
  const filters = document.querySelector('[data-news-filters]');
  if (!controls || !filters) return;

  const entries = [...document.querySelectorAll('[data-news-entry]')];
  const years = [...document.querySelectorAll('[data-news-year]')];
  const empty = document.querySelector('[data-news-empty]');
  const search = controls.querySelector('[data-news-search]');
  const yearSelect = controls.querySelector('[data-news-year-filter]');
  let selectedCategory = 'all';

  const applyFilters = () => {
    const query = search.value.trim().toLocaleLowerCase();
    const selectedYear = yearSelect.value;
    let visibleCount = 0;

    entries.forEach((entry) => {
      const visible = (selectedCategory === 'all' || entry.dataset.category === selectedCategory)
        && (selectedYear === 'all' || entry.dataset.year === selectedYear)
        && (!query || entry.dataset.search.toLocaleLowerCase().includes(query));
      entry.classList.toggle('news-entry-hidden', !visible);
      if (visible) visibleCount += 1;
    });

    years.forEach((year) => {
      const hasVisibleEntry = Boolean(year.querySelector('[data-news-entry]:not(.news-entry-hidden)'));
      year.classList.toggle('news-year-hidden', !hasVisibleEntry);
      // Collapsed older years open automatically when a category filter is chosen.
      if (year instanceof HTMLDetailsElement && hasVisibleEntry) year.open = true;
    });

    if (empty) empty.hidden = visibleCount > 0;
  };

  filters.addEventListener('click', (event) => {
    const button = event.target.closest('[data-news-filter]');
    if (!button) return;
    selectedCategory = button.dataset.newsFilter;
    filters.querySelectorAll('[data-news-filter]').forEach((pill) => {
      const active = pill === button;
      pill.classList.toggle('is-active', active);
      pill.setAttribute('aria-pressed', String(active));
    });
    applyFilters();
  });

  search.addEventListener('input', applyFilters);
  yearSelect.addEventListener('change', applyFilters);
  controls.hidden = false;
  applyFilters();
})();
