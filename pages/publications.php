<?php
$pageTitle = 'Publications';
$activePage = 'publications';
$pageHeading = 'Publications';
$pageIntro = 'Selected publications from the lab and its collaborators, spanning blockchain security, privacy-preserving systems, applied cryptography, cloud identity, and next-generation networks.';
$publications = [
  ['2024', 'IEEE CSCN', 'Footprint-Optimized Orchestration and Management of Secure Complex Services over 6G Continuum', 'Mohammed Alshawki, Péter Vörös', 'https://ieeexplore.ieee.org/abstract/document/10849715/authors#authors'],
  ['2024','IFIPIoT', 'Enhancing IoT Security in 6G Networks: AI-Based Intrusion Detection, Penetration Testing, and Blockchain-Based Trust Management (Work-in-Progress Paper)', 'Mohammed Alshawki, Péter Vörös', 'https://link.springer.com/chapter/10.1007/978-3-031-82065-6_5'],
  ['2023','Complex & Intelligent Systems','Fedlabx: a practical and privacy-preserving framework for federated learning',' Mohammed B. Alshawki, Marcell Zoltay, Marcell Gál', 'https://link.springer.com/article/10.1007/s40747-023-01184-3'],
  ['2023', 'ISSN 1424-8220', 'Privacy-Preserving Blockchain Technologies', 'Mohammad B. Alshawki', 'https://www.mdpi.com/1424-8220/23/16/7172'],
  ['2026','IEEE NetSoft','Edge-Assisted Trust Establishment and Pre-Authentication for 6G Networks','Mohammed B. Alshawki, Janneke van Oosterhout, Yehao Zhou, Daniel H. M. Marques, Sandor Laki, Peter Ligeti','https://ieeexplore.ieee.org/abstract/document/11603459'],
  ['2025','Electronics','Catch Me If You Can: Rogue AI Detection and Correction at Scale','Fatemeh Stodt, Jan Stodt, Mohammed Alshawki, Javad Salimi Sratakhti, Christoph Reich','https://www.mdpi.com/2079-9292/14/20/4122'],
  ['2025', 'ACM CCS 2025', 'Bribers, Bribers on The Chain, Is Resisting All in Vain? Trustless Consensus Manipulation Through Bribing Contracts', 'Bence Soóki-Tóth, István András Seres, Kamilla Kara, Ábel Nagy, Balázs Pejó, Gergely Biczók', 'https://ia.cr/2025/1719'],
  ['2025', 'Journal of Cybersecurity and Privacy', 'Blockchain-Enabled GDPR Compliance Enforcement for IIoT Data Access', 'Amina Isazade, Ali Malik, Mohammed B. Alshawki', 'https://doi.org/10.3390/jcp5040084'],
  ['2024', 'ICRIC 2023 · Springer LNEE', 'Authentication and Data Access Challenges in Safeguarding Industrial IoT', 'Mohammed-Oussama Fadel, Mohammed B. Alshawki', 'https://doi.org/10.1007/978-981-97-3442-9_59'],
  ['2025', 'ACM CCS 2025', 'Forking the RANDAO: Manipulating Ethereum’s Distributed Randomness Beacon', 'Ábel Nagy, János Tapolcai, István András Seres, Bence Ladóczki', 'https://ia.cr/2025/037'],
  ['2025', 'IEEE CIoT 2025', 'Securing Cloud and IoT Identity: An Analysis of Keystone Authentication Mechanisms in OpenStack', 'Obada Alnaddaf, Mohammed B. Alshawki', 'https://doi.org/10.1109/CIoT67574.2025.11410152'],
  ['2025', 'IEEE ICDCS 2025', 'Byzantine-Resilient Federated Learning: Evaluating MPC Approaches', 'Yasin Abdullah, Mohammed B. Alshawki, Peter Ligeti, Wissem Soussi, Burkhard Stiller', 'https://doi.org/10.1109/ICDCSW63273.2025.00101'],
  ['2025', 'ACM AsiaCCS 2025', 'poqeth: Efficient, post-quantum signature verification on Ethereum', 'Ruslan Kysil, István András Seres, Péter Kutas, Nándor Kelecsényi', 'https://doi.org/10.1145/3708821.3736193'],
  ['2025', 'SoftCOM 2025', 'VITA: Verifiable Decentralized Authentication and Access Control in B5G/6G IoT Environments', 'Mohammed B. Alshawki, Yehao Zhou, Sándor Laki, Péter Ligeti', 'https://doi.org/10.23919/SoftCOM66362.2025.11197380'],
  ['2024', 'CSNet 2024', 'Regulatory Compliance Verification: A Privacy Preserving Approach', 'Massimo Morello, Petri Sainio, Mohammed B. Alshawki', 'https://doi.org/10.1109/CSNet64211.2024.10851761'],
  ['2024', 'IEEE Access', 'Blockchain-Based Privacy-Preserving Shop Floor Auditing Architecture', 'Fatemeh Stodt, Mohammed B. Alshawki, Christoph Reich, Fabrice Theoleyre, Peter Ligeti', 'https://doi.org/10.1109/ACCESS.2024.3366492'],
  ['2023', 'WiMob 2023', 'Distributed Cryptography for Lightweight Encryption in Decentralized CP-ABE', 'Mohammed B. Alshawki, Janneke Van Oosterhout, Péter Ligeti, Christoph Reich', 'https://doi.org/10.1109/WiMob58348.2023.10187882'],
  ['2022', 'ITNAC 2022', 'Attribute Verifier for Internet of Things', 'Mohammed B. Alshawki, Yuping Yan, Peter Ligeti, Christoph Reich', 'https://doi.org/10.1109/ITNAC55475.2022.9998348'],
  ['2022', 'ICSIP 2022', 'Security Verification of Key Exchange in Ciphertext-Policy Attribute Based Encryption', 'Baasansuren Bat-Erdene, Yuping Yan, Mohammed B. Alshawki, Peter Ligeti', 'https://doi.org/10.1109/ICSIP55141.2022.9887218'],
];
usort($publications, static fn(array $a, array $b): int => (int) $b[0] <=> (int) $a[0]);

include_once __DIR__ . '/../header.php';
include_once __DIR__ . '/../includes/page-intro.php';
?>
<main class="page-content">
  <div class="container">
    <p class="content-copy">Showing <?= count($publications) ?> records from the main site’s publication archive.</p>
    <div class="publication-list">
      <?php foreach ($publications as [$year, $venue, $title, $authors, $url]): ?>
        <article class="content-card publication-item">
          <span class="card-label"><?= htmlspecialchars($year, ENT_QUOTES, 'UTF-8') ?><?= $venue !== '' ? ' · ' . htmlspecialchars($venue, ENT_QUOTES, 'UTF-8') : '' ?></span>
          <h2><a href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></a></h2>
          <p class="publication-meta"><?= htmlspecialchars($authors, ENT_QUOTES, 'UTF-8') ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
