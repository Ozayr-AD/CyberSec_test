(() => {
  const controls = document.querySelector('[data-explorer-controls]');
  if (!controls) return;
  const topicSelect = controls.querySelector('[data-explorer-topic]');
  const search = controls.querySelector('[data-explorer-search]');
  const sections = [...document.querySelectorAll('[data-explorer-section]')];
  const empty = document.querySelector('[data-explorer-empty]');

  const update = () => {
    const topic = topicSelect.value;
    const query = search.value.trim().toLocaleLowerCase();
    let visibleItems = 0;
    sections.forEach((section) => {
      const topicMatches = topic === 'all' || section.dataset.topic === topic;
      let sectionItems = 0;
      section.querySelectorAll('[data-explorer-item]').forEach((item) => {
        const searchMatches = !query || item.dataset.search.toLocaleLowerCase().includes(query);
        item.hidden = !searchMatches;
        if (searchMatches) sectionItems += 1;
      });
      const titleMatches = !query || section.querySelector('h2').textContent.toLocaleLowerCase().includes(query);
      const visible = topicMatches && (sectionItems > 0 || titleMatches);
      section.hidden = !visible;
      if (visible) visibleItems += sectionItems;
    });
    if (empty) empty.hidden = visibleItems > 0;
  };

  topicSelect.addEventListener('change', update);
  search.addEventListener('input', update);
  controls.hidden = false;
  update();
})();
