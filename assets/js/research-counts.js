(() => {
  const counts = [...document.querySelectorAll('[data-count-up]')];
  if (counts.length === 0 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const formatter = new Intl.NumberFormat(document.documentElement.lang || 'en');
  const animate = (element) => {
    if (element.dataset.countStarted === 'true') return;
    element.dataset.countStarted = 'true';
    const target = Number.parseInt(element.dataset.countTarget, 10);
    if (!Number.isFinite(target) || target < 0) return;

    const duration = 1100;
    const startedAt = performance.now();
    element.textContent = formatter.format(0);
    const frame = (now) => {
      const progress = Math.min(1, (now - startedAt) / duration);
      const eased = 1 - ((1 - progress) ** 3);
      element.textContent = formatter.format(Math.round(target * eased));
      if (progress < 1) window.requestAnimationFrame(frame);
      else element.textContent = formatter.format(target);
    };
    window.requestAnimationFrame(frame);
  };

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        animate(entry.target);
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.45 });
    counts.forEach((element) => observer.observe(element));
  } else {
    counts.forEach(animate);
  }
})();
