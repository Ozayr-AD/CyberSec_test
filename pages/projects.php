<?php
if (!defined('SITE')) { http_response_code(404); exit; }
require_once __DIR__ . '/../includes/i18n.php';
$pageTitle = 'Projects';
$activePage = 'projects';
$pageHeading = 'Projects Overview';
$pageIntro = 'The lab’s projects connect cybersecurity research with practical systems work across B5G networks, distributed machine learning, compliance, and cloud security.';
$pageTitle = site_locale() === 'hu' ? 'Projektek' : 'Projects';
$pageHeading = site_locale() === 'hu' ? 'Projektek áttekintése' : 'Projects Overview';
$pageIntro = site_locale() === 'hu' ? 'A laboratórium projektjei az 5G-n túli hálózatokra, az elosztott gépi tanulásra, a megfelelőségre és a felhőbiztonságra összpontosítanak.' : $pageIntro;
include_once __DIR__ . '/../header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <div class="stats-row" aria-label="Project overview">
      <div class="stat-chip"><strong>4</strong>Main projects</div>
      <div class="stat-chip"><strong>12</strong>Sub-project directions</div>
      <div class="stat-chip"><strong>5G–Cloud</strong>Connected research systems</div>
    </div>
    <div class="content-grid">
      <article class="content-card">
        <span class="card-label">Mobile networks</span>
        <h2>B5G Network Security</h2>
        <p>Beyond 5G networks rely on distributed, software-defined, and cloud-native infrastructure. This project studies authentication, core-network protection, and detection of malicious user equipment in dynamic network environments.</p>
        <div class="project-outcomes">
          <p><strong>For:</strong> Network operators and researchers building beyond-5G systems.</p>
          <p><strong>Aims to:</strong> Develop practical approaches to authentication, API protection, and rogue-device detection.</p>
        </div>
        <details>
          <summary>Project directions</summary>
          <ul>
            <li>Distributed secondary authentication across network domains and edge nodes.</li>
            <li>Web application firewall security for B5G core services and APIs.</li>
            <li>Behavioral detection of rogue or compromised user equipment.</li>
          </ul>
        </details>
      </article>
      <article class="content-card">
        <span class="card-label">Machine learning</span>
        <h2>Distributed ML Security</h2>
        <p>Distributed learning can expose data through model updates and can be disrupted by malicious participants. The project develops privacy-preserving and robust learning methods for environments where data and computation are spread across multiple parties.</p>
        <div class="project-outcomes">
          <p><strong>For:</strong> Organizations training models across separate data holders.</p>
          <p><strong>Aims to:</strong> Protect collaborative training from update leakage and malicious contributions.</p>
        </div>
        <details>
          <summary>Project directions</summary>
          <ul>
            <li>MPC-based federated learning for collaborative training.</li>
            <li>Secure aggregation that protects individual client updates.</li>
            <li>Robustness against poisoned updates and inference attacks.</li>
          </ul>
        </details>
      </article>
      <article class="content-card">
        <span class="card-label">Privacy and governance</span>
        <h2>Compliance Verification</h2>
        <p>This project investigates ways to translate privacy and regulatory requirements into measurable technical controls. It focuses on automated verification, evidence collection, and detecting data flows or access patterns that do not follow policy.</p>
        <div class="project-outcomes">
          <p><strong>For:</strong> Teams responsible for privacy controls and audit readiness.</p>
          <p><strong>Aims to:</strong> Make policy checks and compliance evidence more systematic and privacy-aware.</p>
        </div>
        <details>
          <summary>Project directions</summary>
          <ul>
            <li>Mapping GDPR requirements to technical controls.</li>
            <li>Checking data access, retention, and processing policies.</li>
            <li>Collecting privacy-aware evidence for audits.</li>
          </ul>
        </details>
      </article>
      <article class="content-card">
        <span class="card-label">Cloud infrastructure</span>
        <h2>Cloud Security</h2>
        <p>Cloud Security research strengthens identity, authentication, and access control in modern infrastructure. The work examines token management and adaptive policies that account for context and risk while protecting network and machine-learning services.</p>
        <div class="project-outcomes">
          <p><strong>For:</strong> Cloud operators and developers of hosted services.</p>
          <p><strong>Aims to:</strong> Improve identity and access decisions through context-aware authentication and token policies.</p>
        </div>
        <details>
          <summary>Project directions</summary>
          <ul>
            <li>Authentication and identity management in OpenStack Keystone.</li>
            <li>Risk-aware token lifetime and renewal strategies.</li>
            <li>Access controls for cloud-hosted network and ML services.</li>
          </ul>
        </details>
      </article>
    </div>
    <section class="content-section">
      <h2 class="content-heading">How the projects connect</h2>
      <p class="content-copy">B5G services increasingly run on cloud platforms, while distributed learning can support privacy-aware detection in mobile networks. Compliance verification spans both cloud configurations and data-driven systems, linking the lab’s project directions into a shared research program.</p>
      <p class="content-copy content-copy-spaced"><a class="text-link" href="codebases.php">Explore related codebases</a></p>
    </section>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
