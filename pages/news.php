<?php
$pageTitle = 'News';
$activePage = 'news';
$pageHeading = 'News';
$pageIntro = 'Updates, publications, and events from the ELTE Cybersecurity Lab.';
require_once __DIR__ . '/../auth/AdminAuth.php';
AdminAuth::startSession();
$isAdmin = AdminAuth::check();
$adminCsrfToken = $isAdmin ? AdminAuth::csrfToken() : '';
require_once __DIR__ . '/../includes/news-data.php';
include_once __DIR__ . '/../header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <?php if ($isAdmin && ($_GET['news_update'] ?? '') === 'added'): ?>
      <p class="news-add-result" role="status">The update was added to the news feed.</p>
    <?php endif; ?>
    <?php if ($isAdmin): ?>
    <section class="news-add-panel" aria-labelledby="news-add-heading">
      <div class="news-add-panel-heading">
        <div>
          <p class="news-add-eyebrow">SIGNED IN AS <?= htmlspecialchars((string)($_SESSION['admin_username'] ?? 'Admin'), ENT_QUOTES, 'UTF-8') ?></p>
          <h2 id="news-add-heading">Manage lab news</h2>
        </div>
        <div class="news-add-admin-actions">
          <button class="btn btn-primary" id="news-add-toggle" type="button" aria-expanded="false" aria-controls="news-add-form">Add an update</button>
          <form action="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>admin/logout.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($adminCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <button class="news-add-logout" type="submit">Sign out</button>
          </form>
        </div>
      </div>
      <form class="news-add-form" id="news-add-form" action="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>news-add.php" method="post" hidden>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($adminCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <div class="news-add-fields">
          <div class="news-add-field news-add-field--wide">
            <label for="news-add-title">Update title</label>
            <input id="news-add-title" name="title" type="text" maxlength="300" required>
          </div>
          <div class="news-add-field news-add-field--wide">
            <label for="news-add-home-title">Short homepage title <span>Optional</span></label>
            <input id="news-add-home-title" name="home_title" type="text" maxlength="160">
          </div>
          <div class="news-add-field">
            <label for="news-add-category">Category</label>
            <select id="news-add-category" name="category" required>
              <option value="" selected disabled>Choose a category</option>
              <option>Publication</option>
              <option>Community</option>
              <option>Conference</option>
              <option>Tools</option>
              <option>Event</option>
              <option>Other</option>
            </select>
          </div>
          <div class="news-add-field">
            <label for="news-add-date">Update month</label>
            <input id="news-add-date" name="date_value" type="month" value="<?= date('Y-m') ?>" required>
          </div>
        </div>
        <div class="news-add-actions">
          <button class="btn btn-primary" type="submit">Add update</button>
          <button class="news-add-cancel" id="news-add-cancel" type="button">Cancel</button>
        </div>
      </form>
    </section>
    <?php endif; ?>
    <div class="news-archive" aria-label="News archive">
      <?php foreach ($newsItems as $item): ?>
        <article class="news-archive-item" id="news-<?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') ?>">
          <div class="news-archive-meta">
            <span class="news-archive-meta-line">
              <span class="card-label"><?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?></span>
              <span aria-hidden="true">·</span>
              <time datetime="<?= htmlspecialchars($item['date_value'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['date'], ENT_QUOTES, 'UTF-8') ?></time>
            </span>
          </div>
          <div class="news-archive-content">
            <h2><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h2>
            <?php if (!empty($item['image'])): ?>
              <figure class="news-archive-figure">
                <img style="max-width: 90%; height: auto; object-fit: cover; aspect-ratio: 16/9; border-radius: 8px; margin-bottom: 0.5rem;"
                  src="<?= htmlspecialchars($base . 'assets/images/' . ltrim($item['image'], '/'), ENT_QUOTES, 'UTF-8') ?>"
                  alt="<?= htmlspecialchars($item['image_alt'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                  loading="lazy"
                  decoding="async"
                >
                <?php if (!empty($item['image_caption'])): ?>
                  <figcaption><?= htmlspecialchars($item['image_caption'], ENT_QUOTES, 'UTF-8') ?></figcaption>
                <?php endif; ?>
              </figure>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php if ($isAdmin): ?>
<script>
  (() => {
    const toggle = document.querySelector('#news-add-toggle');
    const form = document.querySelector('#news-add-form');

    const setFormOpen = (isOpen) => {
      form.hidden = !isOpen;
      toggle.setAttribute('aria-expanded', String(isOpen));
      if (isOpen) form.querySelector('[name="title"]').focus();
    };

    toggle.addEventListener('click', () => setFormOpen(form.hidden));
    document.querySelector('#news-add-cancel').addEventListener('click', () => setFormOpen(false));
  })();
</script>
<?php endif; ?>
<?php include __DIR__ . '/../footer.php'; ?>
