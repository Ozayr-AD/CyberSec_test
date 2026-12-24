(() => {
  const controls = document.querySelector('[data-publication-controls]');
  if (!controls) return;
  const items = [...document.querySelectorAll('[data-publication-item]')];
  const year = controls.querySelector('[data-publication-year]');
  const topic = controls.querySelector('[data-publication-topic]');
  const project = controls.querySelector('[data-publication-project]');
  const author = controls.querySelector('[data-publication-author]');
  const empty = document.querySelector('[data-publication-empty]');
  const downloadButtons = [...controls.querySelectorAll('[data-citation-format]')];
  const years = [...document.querySelectorAll('.publication-year')];

  const visibleItems = () => items.filter((item) => !item.hidden);
  const update = () => {
    let count = 0;
    items.forEach((item) => {
      const matches = (year.value === 'all' || item.dataset.year === year.value)
        && (topic.value === 'all' || item.dataset.topics.split(',').includes(topic.value))
        && (project.value === 'all' || item.dataset.projects.split(',').includes(project.value))
        && (author.value === 'all' || item.dataset.authors.split(',').map((name) => name.trim()).includes(author.value));
      item.hidden = !matches;
      if (matches) count += 1;
    });
    years.forEach((section) => {
      section.hidden = !section.querySelector('[data-publication-item]:not([hidden])');
    });
    if (empty) empty.hidden = count > 0;
    downloadButtons.forEach((button) => { button.disabled = count === 0; });
  };

  const bibEscape = (value) => value.replaceAll('\\', '\\\\').replaceAll('{', '\\{').replaceAll('}', '\\}');
  const bibtex = (item) => {
    const type = item.dataset.type === 'journal' ? 'article' : 'inproceedings';
    const venueField = item.dataset.type === 'journal' ? 'journal' : 'booktitle';
    const authors = item.dataset.authors.split(',').map((name) => name.trim()).join(' and ');
    return `@${type}{${item.dataset.id}-${item.dataset.year},\n  author = {${bibEscape(authors)}},\n  title = {${bibEscape(item.dataset.title)}},\n  ${venueField} = {${bibEscape(item.dataset.venue)}},\n  year = {${item.dataset.year}},\n  url = {${item.dataset.url}}\n}`;
  };
  const ris = (item) => [
    `TY  - ${item.dataset.type === 'journal' ? 'JOUR' : 'CONF'}`,
    ...item.dataset.authors.split(',').map((name) => `AU  - ${name.trim()}`),
    `TI  - ${item.dataset.title}`,
    `T2  - ${item.dataset.venue}`,
    `PY  - ${item.dataset.year}`,
    `UR  - ${item.dataset.url}`,
    'ER  -',
  ].join('\n');
  const download = (format) => {
    const selected = visibleItems();
    const isBib = format === 'bib';
    const content = selected.map(isBib ? bibtex : ris).join('\n\n');
    const url = URL.createObjectURL(new Blob([content], { type: 'text/plain;charset=utf-8' }));
    const link = document.createElement('a');
    link.href = url;
    link.download = `elte-cybersecurity-publications.${isBib ? 'bib' : 'ris'}`;
    document.body.append(link);
    link.click();
    link.remove();
    window.setTimeout(() => URL.revokeObjectURL(url), 1000);
  };

  [year, topic, project, author].forEach((select) => select.addEventListener('change', update));
  downloadButtons.forEach((button) => button.addEventListener('click', () => download(button.dataset.citationFormat)));
  controls.hidden = false;
  update();
})();
