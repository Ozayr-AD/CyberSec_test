<?php
if (!defined('SITE')) { http_response_code(404); exit; }
$pageTitle = 'Codebases';
$activePage = 'codebases';
$pageHeading = 'Codebases';
$pageIntro = 'Explore repository-based projects and supporting materials maintained by the ELTE Cybersecurity Lab. Each entry links to its source repository on GitHub.';
include_once __DIR__ . '/../header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <div class="content-grid">
      <article class="content-card"><span class="card-label">Federated learning</span><h2>MPC-based Federated Learning with SPDZ</h2><p>Privacy-preserving federated learning with Flower and MP-SPDZ for secure federated averaging without exposing private client data.</p><a href="https://github.com/elte-cybersec/FL-SPDZ" target="_blank" rel="noopener noreferrer">View repository ↗</a></article>
      <article class="content-card"><span class="card-label">5G networks</span><h2>Full 5G Implementation</h2><p>Installation, configuration, and validation guide for a 5G testbed environment using Open5GS and UERANSIM.</p><a href="https://github.com/elte-cybersec/5G-standard-full-stack" target="_blank" rel="noopener noreferrer">View repository ↗</a></article>
      <article class="content-card"><span class="card-label">Formal verification</span><h2>ProVerif Docker Setup and Usage</h2><p>A Docker-based environment for running ProVerif formal verification workflows and testing protocol models.</p><a href="https://github.com/elte-cybersec/Access-Control-VTT-QX" target="_blank" rel="noopener noreferrer">View repository ↗</a></article>
      <article class="content-card"><span class="card-label">Industrial IoT</span><h2>GDPR-Compliant IIoT Data Encryption</h2><p>Privacy-preserving IIoT encryption and decentralized storage using CP-ABE, IPFS, and smart-contract-based access control.</p><a href="https://github.com/elte-cybersec/gdpr-compliant-IIoT" target="_blank" rel="noopener noreferrer">View repository ↗</a></article>
      <article class="content-card"><span class="card-label">Cloud identity</span><h2>Keystone Authentication Mechanisms</h2><p>Research-oriented setup and analysis of Keystone authentication mechanisms, including password, TOTP, OAuth, and application credentials.</p><a href="https://github.com/elte-cybersec/KeystoneAuthMechanisms" target="_blank" rel="noopener noreferrer">View repository ↗</a></article>
      <article class="content-card"><span class="card-label">Secure aggregation</span><h2>Secure Federated Averaging</h2><p>Privacy-preserving federated learning with secure aggregation, gradient defenses, and gradient-inversion-attack evaluation.</p><a href="https://github.com/elte-cybersec/Secure-Federated-Averaging" target="_blank" rel="noopener noreferrer">View repository ↗</a></article>
      <article class="content-card"><span class="card-label">Homomorphic encryption</span><h2>HE Evaluation</h2><p>Evaluation of homomorphic encryption performance on Azure using BFV and TenSEAL, compared with traditional cryptographic schemes.</p><a href="https://github.com/elte-cybersec/HE-Evaluation" target="_blank" rel="noopener noreferrer">View repository ↗</a></article>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
