(() => {
  const dialog = document.querySelector('.gallery-lightbox');
  if (!dialog) return;

  const image = dialog.querySelector('.gallery-lightbox-image');
  const caption = dialog.querySelector('.gallery-lightbox-caption');
  const openers = [...document.querySelectorAll('.gallery-open')];
  let activeIndex = 0;

  const showImage = (index) => {
    activeIndex = (index + openers.length) % openers.length;
    const opener = openers[activeIndex];
    image.src = opener.dataset.fullSrc;
    image.alt = opener.dataset.caption;
    caption.textContent = opener.dataset.caption;
  };

  openers.forEach((opener, index) => opener.addEventListener('click', () => {
    showImage(index);
    dialog.showModal();
    dialog.querySelector('.gallery-lightbox-close').focus();
  }));

  dialog.querySelector('.gallery-lightbox-close')?.addEventListener('click', () => dialog.close());
  dialog.querySelector('.gallery-lightbox-prev')?.addEventListener('click', () => showImage(activeIndex - 1));
  dialog.querySelector('.gallery-lightbox-next')?.addEventListener('click', () => showImage(activeIndex + 1));
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) dialog.close();
  });
  dialog.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowLeft') showImage(activeIndex - 1);
    if (event.key === 'ArrowRight') showImage(activeIndex + 1);
  });
})();
