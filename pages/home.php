<?php
$pageTitle = 'Cybersecurity Lab';
$activePage = 'home';
include_once __DIR__ . '/../header.php';

?>
<main id="main-content">
  <section class="hero">
    <canvas class="hero-network-canvas" aria-hidden="true"></canvas>
    <div class="container">
      <span class="eyebrow">Faculty of Informatics · Department of Computer Algebra</span>
      <h1>Cybersecurity Lab</h1>
      <p class="tagline">Where we study how complex digital systems fail under attack and how they can be made more secure in practice.</p>
      <div class="actions">
        <a class="btn btn-primary" href="research.php">Explore our research</a>
        <a class="btn btn-outline" href="https://elte-cybersec.github.io/tools/security-gauntlet" target="_blank" rel="noopener noreferrer">Try Security Gauntlet</a>
      </div>
    </div>
  </section>

  <section class="research-overview" id="research" aria-label="Research areas">
    <div class="container">
      <div class="research-grid">
        <details class="research-card research-card-ai">
          <summary>
            <span class="research-icon" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="M20 8v24M8 15l12 5 12-5M8 27l12-7 12 7"/><circle cx="20" cy="8" r="3"/><circle cx="8" cy="15" r="3"/><circle cx="32" cy="15" r="3"/><circle cx="8" cy="27" r="3"/><circle cx="20" cy="20" r="3"/><circle cx="32" cy="27" r="3"/><circle cx="20" cy="32" r="3"/></svg></span>
            <span class="research-title">AI Security</span><span class="research-more" aria-hidden="true">+</span>
          </summary>
          <p>Robustness and privacy of machine-learning systems, especially in federated and distributed settings. Topics include poisoning attacks, privacy leakage, anomaly detection, and emerging foundation-model risks.</p>
        </details>
        <details class="research-card research-card-cloud">
          <summary>
            <span class="research-icon" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="M11 29h19a6 6 0 0 0 .4-12A10 10 0 0 0 11 16a6.5 6.5 0 0 0 0 13Z"/></svg></span>
            <span class="research-title">Cloud Security</span><span class="research-more" aria-hidden="true">+</span>
          </summary>
          <p>Identity, authentication, access control, and adaptive security mechanisms for cloud infrastructures, including decentralized identity and zero-trust approaches.</p>
        </details>
        <details class="research-card research-card-blockchain">
          <summary>
            <span class="research-icon research-bitcoin" aria-hidden="true">₿</span>
            <span class="research-title">Cryptocurrency &amp; Blockchain Security</span><span class="research-more" aria-hidden="true">+</span>
          </summary>
          <p>Public ledgers, wallet privacy, and security in decentralized applications and financial systems.</p>
        </details>
        <details class="research-card research-card-crypto">
          <summary>
            <span class="research-icon" aria-hidden="true"><svg viewBox="0 0 40 40"><rect x="10" y="18" width="20" height="15" rx="3"/><path d="M14 18v-5a6 6 0 0 1 12 0v5M20 24v4"/></svg></span>
            <span class="research-title">Applied Cryptography</span><span class="research-more" aria-hidden="true">+</span>
          </summary>
          <p>Secure computation, advanced encryption, and post-quantum cryptography, with attention to formal models and practical deployment.</p>
        </details>
        <details class="research-card research-card-network">
          <summary>
            <span class="research-icon" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="M20 11v8M10 29l10-10 10 10M10 29h20"/><circle cx="20" cy="8" r="3"/><circle cx="10" cy="31" r="3"/><circle cx="20" cy="19" r="3"/><circle cx="30" cy="31" r="3"/></svg></span>
            <span class="research-title">5G &amp; Next-Generation Network Security</span><span class="research-more" aria-hidden="true">+</span>
          </summary>
          <p>Authentication, network slicing, impersonation threats, and privacy-preserving protocols for modern mobile networks.</p>
        </details>
      </div>
    </div>
  </section>

  <section class="section" id="programs">
    <div class="container">
      <span class="kicker">Programs</span>
      <h2>Study and research with us</h2>
      <p class="lede">From undergraduate projects to doctoral research, the lab welcomes curious students and industry partners.</p>
      <div class="cards">
        <article class="card"><small>Students</small><h3>BSc &amp; MSc projects</h3><p>Thesis topics in cryptography, anomaly detection, and applied system security, supervised by lab researchers.</p><a href="https://www.inf.elte.hu/en">Faculty programs →</a></article>
        <article class="card"><small>Research</small><h3>PhD &amp; research fellowships</h3><p>Research directions include post-quantum cryptography, zero-knowledge protocols, and federated-learning privacy.</p><a href="contact.php">Ask about opportunities →</a></article>
        <article class="card"><small>Industry</small><h3>Partnership &amp; training</h3><p>Joint research, security workshops, and interactive learning tools for organizations.</p><a href="contact.php">Partner with us →</a></article>
      </div>
    </div>
  </section>

  <section class="section rule" id="research-details">
    <div class="container">
      <span class="kicker">Research</span>
      <h2>What we study</h2>
      <p class="lede">A broad set of security challenges, studied through theory and practical evaluation.</p>
      <div class="tiles">
        <article class="tile"><b>Post-Quantum Cryptography</b><p>Quantum-resistant schemes and their real-world implementation trade-offs.</p></article>
        <article class="tile"><b>Zero-Knowledge &amp; Secret Sharing</b><p>Proving facts and distributing trust without exposing sensitive information.</p></article>
        <article class="tile"><b>AI-Supported Security</b><p>Robust machine learning for threat detection and security evaluation.</p></article>
        <article class="tile"><b>Federated Learning Privacy</b><p>Collaborative model training that protects data and model updates.</p></article>
        <article class="tile"><b>Cyber Intelligence &amp; Resilience</b><p>Infrastructure hardening and analysis of security threats.</p></article>
        <article class="tile"><b>Fraud-Prevention Security</b><p>Applied defenses for financial systems and end users.</p></article>
      </div>
      <p class="content-copy content-copy-spaced"><a class="text-link" href="research.php">Explore all research areas</a></p>
    </div>
  </section>

  <section class="section rule" id="people">
    <div class="container">
      <span class="kicker">People</span>
      <h2>Researchers &amp; supervisors</h2>
      <div class="people">
        <article class="person"><h3>Dr. Mohammed Alshawki</h3><p>Associate Professor · Lab Manager</p></article>
        <article class="person"><h3>Dr. Péter Ligeti</h3><p>Associate Professor · Head of Department</p></article>
        <article class="person"><h3>Students and collaborators</h3><p>BSc, MSc, and PhD researchers contribute to lab projects and publications.</p></article>
      </div>
      <p class="content-copy content-copy-spaced"><a class="text-link" href="team.php">Meet the full team</a></p>
    </div>
  </section>

  <section class="apply" id="apply">
    <div class="container">
      <span class="kicker">Join us</span>
      <h2>Curious about cybersecurity?</h2>
      <p>Students, researchers, and industry partners are welcome to get in touch.</p>
      <div class="apply-actions">
        <a class="btn btn-primary" href="mailto:zak@inf.elte.hu">Apply now</a>
        <a class="btn btn-outline" href="contact.php">Contact us</a>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/../footer.php'; ?>