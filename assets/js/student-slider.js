(() => {
  const root = document.querySelector('[data-student-slider]');
  if (!root) return;

  const track = root.querySelector('[data-slider-track]');
  const controls = root.querySelector('[data-slider-controls]');
  const previous = root.querySelector('[data-slider-previous]');
  const next = root.querySelector('[data-slider-next]');
  const status = root.querySelector('[data-slider-status]');
  if (!track || !controls || !previous || !next || !status) return;

  const slides = Array.from(track.children);
  if (slides.length < 2) return;

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let updateFrame = 0;

  const getStep = () => {
    const firstSlide = slides[0];
    const styles = window.getComputedStyle(track);
    const gap = Number.parseFloat(styles.columnGap || styles.gap) || 0;
    return firstSlide.getBoundingClientRect().width + gap;
  };

  const update = () => {
    updateFrame = 0;
    const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
    const step = getStep();
    const first = step > 0
      ? Math.min(slides.length, Math.round(track.scrollLeft / step) + 1)
      : 1;
    const visible = step > 0 ? Math.max(1, Math.ceil(track.clientWidth / step)) : 1;
    const last = Math.min(slides.length, first + visible - 1);

    previous.disabled = track.scrollLeft <= 1;
    next.disabled = track.scrollLeft >= maxScroll - 1;
    status.textContent = (status.dataset.template || '{first}–{last} of {total}')
      .replace('{first}', String(first).padStart(2, '0'))
      .replace('{last}', String(last).padStart(2, '0'))
      .replace('{total}', String(slides.length));
  };

  const queueUpdate = () => {
    if (!updateFrame) updateFrame = window.requestAnimationFrame(update);
  };

  const move = (direction) => {
    track.scrollBy({
      left: getStep() * direction,
      behavior: reducedMotion.matches ? 'instant' : 'smooth',
    });
  };

  previous.addEventListener('click', () => move(-1));
  next.addEventListener('click', () => move(1));
  track.addEventListener('scroll', queueUpdate, { passive: true });
  window.addEventListener('resize', queueUpdate, { passive: true });

  root.classList.add('is-slider-ready');
  controls.hidden = false;
  update();
})();
