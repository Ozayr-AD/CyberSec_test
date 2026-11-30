(() => {
  const placeholders = [...document.querySelectorAll('[data-video-consent]')];

  const createPlaceholder = () => {
    const placeholder = document.createElement('div');
    placeholder.className = 'video-consent-placeholder';
    placeholder.dataset.videoConsent = '';
    const message = document.createElement('p');
    message.textContent = 'This video is hosted by YouTube. Loading it may send your IP address and device data to YouTube.';
    const load = document.createElement('button');
    load.type = 'button';
    load.className = 'btn btn-primary';
    load.dataset.loadVideo = '';
    load.textContent = 'Load YouTube video';
    const note = document.createElement('span');
    note.className = 'video-consent-note';
    note.textContent = 'You can remove the video again after loading it.';
    const policy = document.createElement('a');
    policy.className = 'video-policy-link';
    policy.href = 'privacy.php';
    policy.textContent = 'Privacy details';
    placeholder.append(message, load, note, policy);
    return placeholder;
  };

  const loadVideo = (placeholder) => {
    const frame = document.createElement('iframe');
    frame.src = 'https://www.youtube-nocookie.com/embed/qOlEE2SvmhU';
    frame.title = 'Study at ELTE in the Vibrant City of Budapest';
    frame.loading = 'lazy';
    frame.referrerPolicy = 'strict-origin-when-cross-origin';
    frame.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
    frame.allowFullscreen = true;
    const container = document.createElement('div');
    container.className = 'youtube-embed';
    const remove = document.createElement('button');
    remove.type = 'button';
    remove.className = 'youtube-embed-remove';
    remove.textContent = 'Remove YouTube video';
    remove.addEventListener('click', () => {
      const replacement = createPlaceholder();
      container.replaceWith(replacement);
      replacement.querySelector('[data-load-video]').focus();
    });
    container.append(frame, remove);
    placeholder.replaceWith(container);
  };

  placeholders.forEach((placeholder) => {
    placeholder.querySelector('[data-load-video]')?.addEventListener('click', () => loadVideo(placeholder));
  });
})();
