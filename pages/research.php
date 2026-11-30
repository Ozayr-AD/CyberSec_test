<?php
if (!defined('SITE')) { http_response_code(404); exit; }
require_once __DIR__ . '/../includes/i18n.php';
$pageTitle = 'Research';
$activePage = 'research';
$pageHeading = 'Research Areas';
$pageIntro = 'Our lab studies how to build secure, privacy-preserving, and trustworthy digital systems. We combine theoretical foundations with practical experimentation, including attack analysis, protocol design, implementation, and security evaluation.';
$pageTitle = site_locale() === 'hu' ? 'Kutatás' : 'Research';
$pageHeading = site_locale() === 'hu' ? 'Kutatási területek' : 'Research Areas';
$pageIntro = site_locale() === 'hu' ? 'Laboratóriumunk biztonságos, adatvédelmet biztosító és megbízható digitális rendszereket kutat elméleti és gyakorlati módszerekkel.' : $pageIntro;
include_once __DIR__ . '/../header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <div class="content-grid">
      <article class="content-card"><span class="card-label">01 · Machine learning</span><h2>AI Security</h2><p>We study security and privacy in modern machine-learning systems, including adversarial ML, federated learning, and distributed AI pipelines. Our work examines poisoning, inference, evasion, and privacy attacks, alongside robust training, secure aggregation, anomaly detection, model supply-chain protection, and trustworthy deployment.</p></article>
      <article class="content-card"><span class="card-label">02 · Cloud and identity</span><h2>Cloud Security and Digital Identity</h2><p>Research focuses on authentication, access control, identity federation, and adaptive security for cloud environments. We explore decentralized identity and verifiable credentials, zero-trust architectures, cloud-native security controls, and operational resilience.</p></article>
      <article class="content-card"><span class="card-label">03 · Decentralized systems</span><h2>Cryptocurrency and Blockchain Security</h2><p>We investigate security, privacy, and transparency in blockchain systems and cryptocurrency ecosystems. Topics include ledger analysis, transaction-graph structure, wallet privacy, decentralized applications, and the interaction between protocol guarantees, implementation choices, and user behavior.</p></article>
      <article class="content-card"><span class="card-label">04 · Cryptographic protocols</span><h2>Applied Cryptography</h2><p>The lab works at the intersection of rigorous security models and deployable mechanisms. Interests include secure multiparty computation, attribute-based encryption, privacy-enhancing protocols, and post-quantum cryptography, with attention to implementation trade-offs in constrained environments.</p></article>
      <article class="content-card"><span class="card-label">05 · Mathematical foundations</span><h2>Modelling and Applied Number Theory</h2><p>We use formal models, probabilistic reasoning, and number-theoretic methods to analyze cryptographic constructions, protocols, and attack surfaces. This work supports secure system design and helps evaluate the behavior and limitations of practical mechanisms.</p></article>
      <article class="content-card"><span class="card-label">06 · Mobile networks</span><h2>Next-Generation Network Security</h2><p>We study authentication, privacy, slice isolation, and resilience in 5G and next-generation mobile systems. Current topics include impersonation and signaling attacks, rogue infrastructure, privacy-preserving authentication, and security in virtualized, software-driven network cores.</p></article>
    </div>
    <section class="content-section">
      <h2 class="content-heading">Research in practice</h2>
      <p class="content-copy">Across these areas, we combine protocol design and formal reasoning with implementation, measurement, and adversarial evaluation. See our <a class="text-link" href="projects.php">projects</a> and <a class="text-link" href="publications.php">publications</a> for current work.</p>
    </section>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
