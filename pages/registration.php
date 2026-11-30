<?php
if (!defined('SITE')) { http_response_code(404); exit; }
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../includes/i18n.php';
$pageTitle = site_text('Registration', 'Jelentkezés'); $activePage = 'registration';
$pageHeading = site_text('Registration', 'Jelentkezés');
$pageIntro = site_text('Join the lab through a clear semester flow: discuss your interests, agree on a project, and work with a research mentor.', 'Csatlakozz a laboratóriumhoz egy átlátható féléves folyamaton keresztül: egyeztess az érdeklődésedről, válassz projektet, és dolgozz kutatói mentorral.');
include __DIR__ . '/../header.php'; include __DIR__ . '/../includes/page-intro.php';
$steps = site_locale() === 'hu' ? [
 ['Tájékozódás és kapcsolatfelvétel','Ismerd meg a kutatási területeket, majd írj röviden az érdeklődésedről, tanulmányaidról és céljaidról.','research.php'],
 ['Témaválasztás és egyeztetés','Válassz szakdolgozati, projekt- vagy kutatási témát, és egyeztess a félév céljairól.','contact.php'],
 ['Félévkezdés és terv','A mentorral véglegesítsétek a feladatot, előismereteket, mérföldköveket és a találkozók rendjét.','team.php'],
 ['Heti munka és konzultáció','Dolgozz önállóan és a labor közösségével, rendszeres mentorálással és visszajelzéssel.','projects.php'],
 ['Bemutatás és lezárás','Mutasd be az eredményeket, dokumentáld a munkát, és egyeztessétek a lehetséges folytatást.','publications.php'],
] : [
 ['Explore and get in touch','Review the lab’s research areas, then tell us about your interests, studies, and goals.','research.php'],
 ['Choose a topic together','Discuss a thesis, project, or research topic with the lab and agree on semester goals.','contact.php'],
 ['Agree on a semester plan','With your mentor, define the task, prerequisites, milestones, and meeting schedule.','team.php'],
 ['Work and meet regularly','Work with the lab through mentoring, feedback, and research discussions.','projects.php'],
 ['Present and wrap up','Present your results, document the work, and discuss possible next steps.','publications.php'],
];
?>
<main class="page-content"><div class="container"><div class="registration-timeline"><?php foreach ($steps as $i => [$title,$description,$route]): ?><section class="registration-step"><span class="registration-number"><?= $i + 1 ?></span><article class="content-card"><h2><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></p><a class="text-link" href="<?= htmlspecialchars($base . $route, ENT_QUOTES, 'UTF-8') ?>"><?= site_text('Learn more', 'További információ') ?> →</a></article></section><?php endforeach; ?></div></div></main><?php include __DIR__ . '/../footer.php'; ?>
