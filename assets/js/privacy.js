/**
 * Cookie consent.
 * - The choice is stored in the first-party cookie "elte_consent" ("essential" or "youtube") for 180 days.
 * - The bar ([data-cookie-banner]) appears on the first visit and whenever a [data-cookie-settings] link is used.
 * - Videos ([data-video-embed]) load automatically only with the "youtube" choice;
 *   otherwise their note ([data-video-off]) stays visible.
 */
(() => {
  const COOKIE_NAME = 'elte_consent';
  const MAX_AGE_SECONDS = 60 * 60 * 24 * 180;
  const root = document.documentElement;
  const banner = document.querySelector('[data-cookie-banner]');
  const embeds = [...document.querySelectorAll('[data-video-embed]')];
  if (!banner) return;

  let returnFocus = null;

  const readConsent = () => {
    const match = document.cookie.match(/(?:^|;\s*)elte_consent=(essential|youtube)(?:;|$)/);
    return match ? match[1] : null;
  };

  const writeConsent = (value) => {
    const secure = window.location.protocol === 'https:' ? '; Secure' : '';
    document.cookie = `${COOKIE_NAME}=${value}; Max-Age=${MAX_AGE_SECONDS}; Path=/; SameSite=Lax${secure}`;
  };

  const renderVideos = (allowed) => {
    embeds.forEach((box) => {
      const note = box.querySelector('[data-video-off]');
      const frame = box.querySelector('iframe');
      if (allowed && !frame) {
        const iframe = document.createElement('iframe');
        iframe.src = box.dataset.videoSrc;
        iframe.title = box.dataset.videoTitle || '';
        iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
        iframe.referrerPolicy = 'strict-origin-when-cross-origin';
        iframe.allowFullscreen = true;
        box.append(iframe);
      } else if (!allowed && frame) {
        frame.remove();
      }
      if (note) note.hidden = allowed;
    });
  };

  const syncBannerHeight = () => {
    root.style.setProperty('--cookie-banner-height', `${banner.offsetHeight}px`);
  };

  const openBanner = (trigger = null) => {
    const current = readConsent();
    banner.querySelectorAll('[data-consent]').forEach((button) => {
      button.setAttribute('aria-pressed', String(button.dataset.consent === current));
    });
    returnFocus = trigger;
    banner.hidden = false;
    root.classList.add('has-cookie-banner');
    syncBannerHeight();
    if (trigger) banner.querySelector('[data-cookie-banner-title]')?.focus();
  };

  const closeBanner = () => {
    banner.hidden = true;
    root.classList.remove('has-cookie-banner');
    if (returnFocus && returnFocus.isConnected && returnFocus.offsetParent !== null) returnFocus.focus();
    returnFocus = null;
  };

  banner.addEventListener('click', (event) => {
    const button = event.target.closest('[data-consent]');
    if (!button) return;
    const choice = button.dataset.consent;
    writeConsent(choice);
    renderVideos(choice === 'youtube');
    closeBanner();
  });

  document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-cookie-settings]');
    if (!trigger) return;
    event.preventDefault();
    openBanner(trigger);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !banner.hidden && readConsent()) closeBanner();
  });

  window.addEventListener('resize', () => {
    if (!banner.hidden) syncBannerHeight();
  }, { passive: true });

  const consent = readConsent();
  renderVideos(consent === 'youtube');
  if (!consent) openBanner();
})();
