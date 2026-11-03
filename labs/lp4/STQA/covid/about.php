<?php
require_once __DIR__ . '/includes/validation.php';
$pageTitle = 'About | COVIDCare';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">ABOUT COVIDCARE</p><h1>Reliable information for everyday choices.</h1><p>COVIDCare shares general COVID-19 information, prevention guidance, and a community space for registered members.</p></div></section>
<section class="section"><div class="container narrow"><h2>Purpose</h2><p>This COVID-19 information website was created as a mini project using HTML, CSS, JavaScript, PHP, and MySQL. </p><h2>Educational scope</h2><p>Health information is general and is not a substitute for official public-health sources or professional medical advice. This site has no live statistics, clinical features, or external data feeds.</p><div class="notice"><strong>How the website works:</strong> HTML presents the pages, CSS controls the design, JavaScript provides immediate feedback, and PHP handles website functionality. MySQL stores account and community data.</div><h2>Technology</h2><ul class="check-list"><li>PHP built-in development server for local learning (no Apache configuration).</li><li>MySQL persistence accessed with PDO prepared statements.</li><li>PHP and JavaScript validation with documented rules.</li><li>Validated and escaped website content.</li></ul></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
