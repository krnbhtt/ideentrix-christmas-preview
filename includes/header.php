<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="theme-color" content="#0a1624">
  <link rel="icon" href="assets/favicon.png" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,560;9..144,700&family=Manrope:wght@400;500;650;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/site.css">
  <script>
    (function () {
      var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      document.documentElement.classList.add("js");
      document.documentElement.classList.toggle("reduce-motion", reduce);
      document.documentElement.classList.toggle("is-january", new Date().getMonth() === 0);
    })();
  </script>
</head>
<body>
  <a class="skip" href="#main">Skip to content</a>
  <header class="site-header">
    <div class="header-inner">
      <a class="logo" href="index.php"><img src="assets/logo.webp" alt="Ideentrix" width="520" height="416"></a>
      <nav class="desk-nav" aria-label="Primary">
        <a href="index.php"<?= nav_current('home', $page) ?>>Home</a>
        <a href="services.php"<?= nav_current('services', $page) ?>>Services</a>
        <a href="packages.php"<?= nav_current('packages', $page) ?>>Packages</a>
        <a href="portfolio.php"<?= nav_current('portfolio', $page) ?>>Portfolio</a>
        <a href="about.php"<?= nav_current('about', $page) ?>>About</a>
        <a href="contact.php"<?= nav_current('contact', $page) ?>>Contact</a>
      </nav>
      <div class="header-spacer"></div>
      <button type="button" class="btn btn-gold header-cta" data-open="preview">Get Your Free Preview</button>
      <button type="button" class="motion-toggle" id="motionToggle" aria-pressed="false">
        <span class="when-playing">Pause</span><span class="when-paused">Play</span>
      </button>
      <button type="button" class="menu-btn" id="drawerOpen" aria-expanded="false" aria-controls="drawer" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <dialog class="nav-dialog" id="drawer" aria-label="Navigation">
    <nav class="nav-sheet" aria-label="Mobile">
      <button type="button" class="close-x" data-close autofocus>Close</button>
      <a href="index.php"<?= nav_current('home', $page) ?>>Home</a>
      <a href="services.php"<?= nav_current('services', $page) ?>>Services</a>
      <a href="packages.php"<?= nav_current('packages', $page) ?>>Packages</a>
      <a href="portfolio.php"<?= nav_current('portfolio', $page) ?>>Portfolio</a>
      <a href="about.php"<?= nav_current('about', $page) ?>>About</a>
      <a href="contact.php"<?= nav_current('contact', $page) ?>>Contact</a>
      <button type="button" class="btn btn-gold" data-open="preview">Get Your Free Preview</button>
    </nav>
  </dialog>

  <main id="main">
