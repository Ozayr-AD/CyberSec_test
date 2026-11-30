<?php
if (!defined('SITE')) { http_response_code(404); exit; }
require_once __DIR__ . '/../includes/i18n.php';
$pageTitle = site_locale() === 'hu' ? 'Kiberbiztonsági Laboratórium' : 'Cybersecurity Lab';
$activePage = 'home';
require_once __DIR__ . '/../includes/news-data.php';

$latestPublication = null;
$latestResearch = null;
$latestProjectActivity = null;
foreach ($newsItems as $item) {
  $category = strtolower((string) ($item['category'] ?? ''));
  if ($latestPublication === null && $category === 'publication') $latestPublication = $item;
  if ($latestResearch === null && in_array($category, ['research', 'conference'], true)) $latestResearch = $item;
  if ($latestProjectActivity === null && ($category === 'project' || !empty($item['related_project']))) $latestProjectActivity = $item;
}

$latestHighlights = [];
if ($latestPublication !== null) {
  $latestHighlights[] = ['type' => 'Publication', 'date' => $latestPublication['date'], 'date_value' => $latestPublication['date_value'], 'title' => $latestPublication['home_title'] ?? $latestPublication['title'], 'href' => 'news.php#news-' . $latestPublication['id'], 'link' => 'Read update'];
}
if ($latestResearch !== null) {
  $latestHighlights[] = ['type' => 'Research', 'date' => $latestResearch['date'], 'date_value' => $latestResearch['date_value'], 'title' => $latestResearch['home_title'] ?? $latestResearch['title'], 'href' => 'news.php#news-' . $latestResearch['id'], 'link' => 'Read update'];
}
if ($latestProjectActivity !== null) {
  $isProjectUpdate = strtolower((string) ($latestProjectActivity['category'] ?? '')) === 'project';
  $latestHighlights[] = [
    'type' => 'Project',
    'date' => $latestProjectActivity['date'],
    'date_value' => $latestProjectActivity['date_value'],
    'title' => $isProjectUpdate ? ($latestProjectActivity['home_title'] ?? $latestProjectActivity['title']) : 'B5G Network Security',
    'href' => 'projects.php',
    'link' => 'Explore project',
  ];
}
usort($latestHighlights, static fn(array $a, array $b): int => strcmp((string) $b['date_value'], (string) $a['date_value']));

include_once __DIR__ . '/../header.php';
?>
<main id="main-content">
  <section class="hero">
    <div class="container hero-layout">
      <div class="hero-copy">
      <span class="eyebrow">Faculty of Informatics · Department of Computer Algebra</span>
      <h1>Cybersecurity Lab</h1>
      <p class="tagline">Where we study how complex digital systems fail under attack and how they can be made more secure in practice.</p>
      <div class="actions">
        <a class="btn btn-primary" href="research.php">Explore our research</a>
        <a class="btn btn-outline" href="https://elte-cybersec.github.io/tools/security-gauntlet" target="_blank" rel="noopener noreferrer">Try Security Gauntlet <span aria-hidden="true">↗</span></a>
      </div>
      </div>
      <figure class="hero-diagram" aria-labelledby="hero-diagram-caption">
        <div class="hero-diagram-heading">
          <span>Research model</span>
          <strong>From attack analysis to resilient systems</strong>
        </div>
        <svg viewBox="0 0 640 360" role="img" aria-labelledby="system-diagram-title system-diagram-description">
          <title id="system-diagram-title">Conceptual system attack and defense model</title>
          <desc id="system-diagram-description">A user request passes through a service API to protected data. An attacker probes the service while security controls are tested and strengthened.</desc>
          <defs>
            <marker id="flow-arrow" markerWidth="8" markerHeight="8" refX="6" refY="4" orient="auto"><path d="M0 0 8 4 0 8Z" fill="#009FA3" /></marker>
            <marker id="attack-arrow" markerWidth="8" markerHeight="8" refX="6" refY="4" orient="auto"><path d="M0 0 8 4 0 8Z" fill="#b54b55" /></marker>
          </defs>
          <path class="diagram-flow" d="M174 151h63M403 151h63" marker-end="url(#flow-arrow)" />
          <rect class="diagram-defense" x="220" y="78" width="200" height="155" rx="18" />
          <text class="diagram-defense-label" x="240" y="101">DEFENSE CONTROLS</text>
          <rect class="diagram-node" x="28" y="120" width="146" height="64" rx="12" />
          <circle class="diagram-node-mark" cx="52" cy="152" r="8" />
          <text class="diagram-node-label" x="70" y="148">User</text>
          <text class="diagram-node-sub" x="70" y="166">request</text>
          <rect class="diagram-node diagram-node-service" x="249" y="120" width="142" height="64" rx="12" />
          <text class="diagram-node-label" x="270" y="148">Service API</text>
          <text class="diagram-node-sub" x="270" y="166">system boundary</text>
          <rect class="diagram-node" x="466" y="120" width="146" height="64" rx="12" />
          <path class="diagram-data-mark" d="M490 143c0-5 28-5 28 0v19c0 5-28 5-28 0Zm0 0c0 5 28 5 28 0m-28 9c0 5 28 5 28 0" />
          <text class="diagram-node-label" x="530" y="148">Data</text>
          <text class="diagram-node-sub" x="530" y="166">assets</text>
          <rect class="diagram-attacker" x="28" y="270" width="146" height="54" rx="12" />
          <text class="diagram-attacker-label" x="50" y="292">Attacker</text>
          <text class="diagram-attacker-sub" x="50" y="309">probe · exploit</text>
          <path class="diagram-attack" d="M174 296h37c22 0 23-36 38-76" marker-end="url(#attack-arrow)" />
          <text class="diagram-attack-label" x="207" y="281">attack path</text>
          <text class="diagram-caption" x="250" y="213">Observe · test · harden</text>
        </svg>
        <figcaption id="hero-diagram-caption">How an attacker probes a service and how defense controls protect its data.</figcaption>
      </figure>
    </div>
  </section>

  <section class="news-spotlight" aria-labelledby="news-spotlight-title">
    <div class="container">
      <div class="news-spotlight-heading">
        <h2 id="news-spotlight-title">Latest From Us</h2>
        <a class="news-spotlight-all" href="news.php">All updates <span aria-hidden="true">&#8594;</span></a>
      </div>
      <div class="news-spotlight-grid">
        <article class="updates-card updates-card-news">
          <span class="updates-card-label">News</span>
          <h3>Latest news</h3>
          <ol class="news-timeline">
            <?php foreach (array_slice($newsItems, 0, 3) as $item): ?>
              <li>
                <time datetime="<?= htmlspecialchars($item['date_value'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['date'], ENT_QUOTES, 'UTF-8') ?></time>
                <a href="news.php#news-<?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['home_title'] ?? $item['title'], ENT_QUOTES, 'UTF-8') ?></a>
              </li>
            <?php endforeach; ?>
          </ol>
          <a class="updates-card-link" href="news.php">View all news <span aria-hidden="true">&#8594;</span></a>
        </article>
        <?php foreach ($latestHighlights as $highlight): ?>
          <article class="updates-card updates-card-highlight">
            <span class="updates-card-label"><?= htmlspecialchars($highlight['type'], ENT_QUOTES, 'UTF-8') ?> <span aria-hidden="true">·</span> <?= htmlspecialchars($highlight['date'], ENT_QUOTES, 'UTF-8') ?></span>
            <h3><?= htmlspecialchars($highlight['title'], ENT_QUOTES, 'UTF-8') ?></h3>
            <a class="updates-card-link" href="<?= htmlspecialchars($highlight['href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($highlight['link'], ENT_QUOTES, 'UTF-8') ?> <span aria-hidden="true">&#8594;</span></a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php if (false && !empty($newsItems)): ?>
    <section class="news-spotlight" aria-labelledby="news-spotlight-title">
      <div class="container news-spotlight-inner">
        <div class="news-spotlight-heading">
          <div>
            <span class="news-spotlight-kicker">From the lab</span>
            <h2 id="news-spotlight-title">Latest news</h2>
          </div>
          <a class="news-spotlight-all" href="news.php">All news <span aria-hidden="true">→</span></a>
        </div>
        <?php $featuredNews = $newsItems[0]; ?>
        <article class="news-spotlight-featured">
          <a class="news-spotlight-featured-link" href="news.php#news-<?= htmlspecialchars($featuredNews['id'], ENT_QUOTES, 'UTF-8') ?>">
          <div class="news-spotlight-meta">
            <span><?= htmlspecialchars($featuredNews['category'], ENT_QUOTES, 'UTF-8') ?></span>
            <span aria-hidden="true">·</span>
            <time datetime="<?= htmlspecialchars($featuredNews['date_value'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($featuredNews['date'], ENT_QUOTES, 'UTF-8') ?></time>
          </div>
          <h3><?= htmlspecialchars($featuredNews['home_title'] ?? $featuredNews['title'], ENT_QUOTES, 'UTF-8') ?></h3>
          <span class="news-spotlight-read">Read story <span aria-hidden="true">&#8594;</span></span>
          </a>
        </article>
        <?php if (count($newsItems) > 1): ?>
          <div class="news-spotlight-recent" aria-label="More recent updates">
            <?php foreach (array_slice($newsItems, 1, 2) as $item): ?>
              <a class="news-spotlight-item" href="news.php#news-<?= htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') ?>">
                <span class="news-spotlight-item-meta"><?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?> <span aria-hidden="true">·</span> <time datetime="<?= htmlspecialchars($item['date_value'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['date'], ENT_QUOTES, 'UTF-8') ?></time></span>
                <span class="news-spotlight-item-title"><?= htmlspecialchars($item['home_title'] ?? $item['title'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="news-spotlight-item-arrow" aria-hidden="true">→</span>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  <?php endif; ?>

  <section class="research-overview" id="research" aria-labelledby="research-title">
    <div class="container">
      <div class="research-intro">
        <span class="kicker">Research</span>
        <h2 id="research-title">Security research, from theory to practice</h2>
        <p class="lede">We connect foundational methods with practical testing across six broad themes.</p>
      </div>
      <h3 class="research-subheading">Core themes</h3>
      <div class="research-grid">
        <article class="research-card research-card-ai">
          <div class="research-card-heading">
            <span class="research-icon" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="M20 8v24M8 15l12 5 12-5M8 27l12-7 12 7"/><circle cx="20" cy="8" r="3"/><circle cx="8" cy="15" r="3"/><circle cx="32" cy="15" r="3"/><circle cx="8" cy="27" r="3"/><circle cx="20" cy="20" r="3"/><circle cx="32" cy="27" r="3"/><circle cx="20" cy="32" r="3"/></svg></span>
            <h4 class="research-title">AI Security</h4>
          </div>
          <p>Study poisoning, inference, and privacy attacks alongside robust training and secure aggregation.</p>
        </article>
        <article class="research-card research-card-cloud">
          <div class="research-card-heading">
            <span class="research-icon" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="M11 29h19a6 6 0 0 0 .4-12A10 10 0 0 0 11 16a6.5 6.5 0 0 0 0 13Z"/></svg></span>
            <h4 class="research-title">Cloud Security and Digital Identity</h4>
          </div>
          <p>Examine authentication, access control, decentralized identity, and zero-trust approaches.</p>
        </article>
        <article class="research-card research-card-blockchain">
          <div class="research-card-heading">
            <span class="research-icon research-bitcoin" aria-hidden="true">₿</span>
            <h4 class="research-title">Cryptocurrency and Blockchain Security</h4>
          </div>
          <p>Public ledgers, wallet privacy, and security in decentralized applications and financial systems.</p>
        </article>
        <article class="research-card research-card-crypto">
          <div class="research-card-heading">
            <span class="research-icon" aria-hidden="true"><svg viewBox="0 0 40 40"><rect x="10" y="18" width="20" height="15" rx="3"/><path d="M14 18v-5a6 6 0 0 1 12 0v5M20 24v4"/></svg></span>
            <h4 class="research-title">Applied Cryptography</h4>
          </div>
          <p>Secure computation, advanced encryption, and post-quantum cryptography, with attention to formal models and practical deployment.</p>
        </article>
        <article class="research-card research-card-network">
          <div class="research-card-heading">
            <span class="research-icon" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="M20 11v8M10 29l10-10 10 10M10 29h20"/><circle cx="20" cy="8" r="3"/><circle cx="10" cy="31" r="3"/><circle cx="20" cy="19" r="3"/><circle cx="30" cy="31" r="3"/></svg></span>
            <h4 class="research-title">Next-Generation Network Security</h4>
          </div>
          <p>Authentication, network slicing, impersonation threats, and privacy-preserving protocols for modern mobile networks.</p>
        </article>
        <article class="research-card research-card-math">
          <div class="research-card-heading">
            <span class="research-icon research-math-icon" aria-hidden="true">∑</span>
            <h4 class="research-title">Modelling and Applied Number Theory</h4>
          </div>
          <p>Use formal models and number-theoretic methods to analyze cryptographic constructions and protocols.</p>
        </article>
      </div>
      <section class="research-directions" id="research-details" aria-labelledby="research-directions-title">
        <div class="research-directions-heading">
          <h3 id="research-directions-title" class="research-subheading">Focused research directions</h3>
          <p class="research-directions-lede">Specific questions connect these themes to protocols, systems, and people.</p>
        </div>
        <div class="research-direction-list">
          <article class="research-direction"><h4>Post-Quantum Cryptography</h4><p>Quantum-resistant schemes and their real-world implementation trade-offs.</p></article>
          <article class="research-direction"><h4>Zero-Knowledge and Secret Sharing</h4><p>Proving facts and distributing trust without exposing sensitive information.</p></article>
          <article class="research-direction"><h4>AI-Supported Security</h4><p>Robust machine learning for threat detection and security evaluation.</p></article>
          <article class="research-direction"><h4>Federated Learning Privacy</h4><p>Collaborative model training that protects data and model updates.</p></article>
          <article class="research-direction"><h4>Cyber Intelligence and Resilience</h4><p>Infrastructure hardening and analysis of security threats.</p></article>
          <article class="research-direction"><h4>Fraud-Prevention Security</h4><p>Applied defenses for financial systems and end users.</p></article>
        </div>
        <p class="research-more-link"><a class="text-link" href="research.php">Explore all research areas <span aria-hidden="true">→</span></a></p>
      </section>
    </div>
  </section>

  <section class="elte-video-section" aria-labelledby="elte-video-title">
    <div class="container elte-video-layout">
      <div class="elte-video-copy">
        <span class="kicker">Study at ELTE</span>
        <h2 id="elte-video-title">Build your future in Budapest</h2>
        <p>Discover student life at Eötvös Loránd University, in a city full of culture, energy, and new opportunities.</p>
        <a class="btn btn-primary" href="https://www.elte.hu/en" target="_blank" rel="noopener noreferrer">
          Explore ELTE <span aria-hidden="true">&#8599;</span>
        </a>
      </div>
      <div class="elte-video-frame">
        <div class="video-consent-placeholder" data-video-consent>
          <p><?= site_text('This video is hosted by YouTube. Load it to allow YouTube to receive your IP address and device data.', 'A videót a YouTube tárolja. Betöltésével a YouTube megkapja az IP-címedet és az eszközöd adatait.') ?></p>
          <button class="btn btn-primary" type="button" data-load-video><?= site_text('Load YouTube video', 'YouTube-videó betöltése') ?></button>
          <span class="video-consent-note"><?= site_text('YouTube may receive your IP address and device data when the video loads.', 'A YouTube a videó betöltésekor megkaphatja az IP-címedet és az eszközöd adatait.') ?></span>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="programs">
    <div class="container">
      <span class="kicker">Programs</span>
      <h2>Study and research with us</h2>
      <p class="lede">From undergraduate projects to doctoral research, the lab welcomes curious students and industry collaborators.</p>
      <div class="cards">
        <article class="card"><small>Students</small><h3>BSc &amp; MSc projects</h3><p>Thesis topics in cryptography, anomaly detection, and applied system security, supervised by lab researchers.</p><a href="https://www.inf.elte.hu/en">Faculty programs →</a></article>
        <article class="card"><small>Research</small><h3>PhD &amp; research fellowships</h3><p>Research directions include post-quantum cryptography, zero-knowledge protocols, and federated-learning privacy.</p><a href="contact.php">Ask about opportunities →</a></article>
        <article class="card"><small>Industry</small><h3>Collaborations &amp; training</h3><p>Joint research, security workshops, and interactive learning tools for organizations.</p><a href="contact.php">Collaborate with us →</a></article>
      </div>
    </div>
  </section>

  <section class="apply" id="apply">
    <div class="container">
      <span class="kicker">Join us</span>
      <h2>Curious about cybersecurity?</h2>
      <p>Students, researchers, and industry collaborators are welcome to get in touch.</p>
      <div class="apply-actions">
        <a class="btn btn-primary" href="contact.php">Contact us</a>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
