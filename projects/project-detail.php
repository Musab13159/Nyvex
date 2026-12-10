<?php
declare(strict_types=1);
$file = __DIR__ . '/projects.json';
$items = is_file($file) ? json_decode((string)file_get_contents($file), true) : [];
$slug = (string)($_GET['slug'] ?? '');
$project = null;
if (is_array($items)) foreach ($items as $item) if (is_array($item) && ($item['slug'] ?? '') === $slug) { $project = $item; break; }
function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
if (!$project) { http_response_code(404); $title='Project niet gevonden'; $description='Dit project is niet beschikbaar.'; }
else { $title=(string)($project['name'] ?? 'Project'); $description=(string)($project['description'] ?? ''); }
?>
<!doctype html>
<html lang="nl"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($title)?> — NYVEX</title>
<meta name="description" content="<?=e($description)?>">
<meta name="theme-color" content="#f5f0e6">
<link rel="icon" href="../assets/images/nyvex-logo.png" type="image/png">
<link rel="stylesheet" href="../assets/css/style.css?v=cookie-consent-20261210">
<script src="../assets/js/language-en.js?v=english-switch-fix-20261207"></script>
<script src="../assets/js/main.js?v=cookie-consent-v2-20261210" defer></script></head>
<body>
<a class="skip-link" href="#main">Ga naar inhoud</a>
  <header class="site-header">
    <div class="nav-wrap">
<a class="brand" href="../index.html" aria-label="NYVEX home"><img class="brand-logo" src="../assets/images/nyvex-logo.png?v=nyvex-home-logo-20261205" alt="NYVEX logo"></a><button class="menu-toggle" aria-label="Menu openen" aria-expanded="false" aria-controls="primary-nav"><span></span><span></span><span></span></button>
      <nav id="primary-nav" class="primary-nav"><a class="mobile-only-nav-item" href="../index.html">Home</a>
<a href="../index.html#werk">Projecten</a><a href="../index.html#diensten">Diensten</a><a href="../index.html#werkwijze">Werkwijze</a><a href="../over-nyvex.html">Over NYVEX</a><a class="mobile-only-nav-item" href="../websiteonderhoud.html">Websiteonderhoud</a><a class="mobile-only-nav-item" href="../faq.html">Veelgestelde vragen</a><a class="mobile-only-nav-item" href="../privacy.html">Privacyverklaring</a><a class="mobile-only-nav-item" href="../cookies.html">Cookiebeleid</a><a class="mobile-only-nav-item" href="../voorwaarden.html">Algemene voorwaarden</a>
        <div class="language-switch">
<button class="language-current" type="button" aria-expanded="false" aria-haspopup="true">NL <span aria-hidden="true">⌄</span></button>
          <div class="language-menu" hidden>
<button class="language-option" type="button" data-language="nl">NL · Nederlands</button><button class="language-option" type="button" data-language="en">EN · English</button>
          </div>
        </div>
<a class="nav-cta" href="../index.html#contact">Laten we praten <span aria-hidden="true">↗</span></a>
      </nav>
    </div>
  </header>
  <main id="main">
    <section class="page-hero">
      <div class="section-shell">
        <div class="section-kicker">
NYVEX / PROJECT
        </div>
        <h1>
<?=e($title)?>
        </h1>
<?php if (!$project): ?>
        <p>
Dit project bestaat niet (meer) of is nog niet gepubliceerd.
        </p>
<a class="button button-lime" href="../index.html#werk">Terug naar portfolio <span>↗</span></a>
      </div>
    </section>
<?php else: ?>
    <p>
<?=e($description)?>
    </p>
  </div>
</section>
<section class="prose-section">
  <div class="section-shell prose-layout">
    <aside class="prose-aside">
PROJECT / <?=e(strtoupper((string)($project['category'] ?? 'WEBDESIGN')))?>
    </aside>
    <article class="prose">
<?php if (!empty($project['preview'])): ?>
      <img src="../<?=e($project['preview'])?>" alt="Websitevoorbeeld voor <?=e($title)?>" style="width:100%;height:auto">
<?php endif; ?><?php foreach (($project['sections'] ?? []) as $section): ?>
      <h2>
<?=e($section['heading'] ?? '')?>
      </h2>
      <p>
<?=e($section['text'] ?? '')?>
      </p>
<?php endforeach; ?><?php if (!empty($project['technologies'])): ?>
      <h2>
Technologie
      </h2>
      <p>
<?=e(implode(' · ', $project['technologies']))?>
      </p>
<?php endif; ?><?php if (!empty($project['url']) && filter_var($project['url'], FILTER_VALIDATE_URL) && str_starts_with($project['url'], 'https://')): ?>
      <p>
<a class="text-link" href="<?=e($project['url'])?>" target="_blank" rel="noopener noreferrer">Bekijk de live website ↗</a>
      </p>
<?php endif; ?>
    </article>
  </div>
</section>
<?php endif; ?>
</main>
<footer class="site-footer">
<video class="footer-background-video" autoplay muted loop playsinline aria-hidden="true">
  <source src="../video/19198106-uhd_3840_2160_30fps.mp4" type="video/mp4">
</video>
  <div class="footer-main">
    <div class="footer-brand">
<a class="footer-wordmark" href="../index.html" aria-label="NYVEX home"><img class="footer-logo" src="../assets/images/nyvex-logo.png?v=nyvex-home-logo-20261205" alt="NYVEX logo"></a>
      <p>
Webdesign & development
        <br>
Professionele websites voor ondernemers.
        <br>
Modern. Snel. Gebruiksvriendelijk.
      </p>
<span class="footer-location">INDEPENDENT WEB STUDIO · NL</span>
    </div>
    <div class="footer-col">
      <h2>
Website
      </h2>
<a href="../index.html">Home</a><a href="../index.html#werk">Projecten</a><a href="../index.html#diensten">Diensten</a><a href="../index.html#werkwijze">Werkwijze</a><a href="../over-nyvex.html">Over NYVEX</a><a href="../websiteonderhoud.html">Websiteonderhoud</a><a href="../index.html#contact">Contact</a>
    </div>
    <div class="footer-col">
      <h2>
Juridisch
      </h2>
<a href="../privacy.html">Privacyverklaring</a><a href="../voorwaarden.html">Algemene voorwaarden</a><a href="../cookies.html">Cookiebeleid</a><a href="../faq.html">Veelgestelde vragen</a>
    </div>
    <div class="footer-col footer-contact">
      <h2>
Contact
      </h2>
<a href="mailto:musabsever2007@gmail.com">musabsever2007@gmail.com</a><a href="tel:+31686245636">06 86245636</a><a class="footer-start" href="../index.html#contact">Laten we praten ↗</a>
    </div>
  </div>
  <div class="footer-registration">BTW-nummer: nog niet bekend <span aria-hidden="true">·</span> KvK-nummer: nog niet bekend</div>
  <div class="footer-bottom">
<span>© 2026 NYVEX. Alle rechten voorbehouden.</span><a href="#main">Terug naar boven ↑</a><span>DESIGN WITH INTENTION.</span>
  </div>
</footer>
</body>
</html>