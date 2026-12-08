<?php
declare(strict_types=1);
$page = 'services';
require __DIR__ . '/includes/header.php';
?>
<header class="page-hero">
      <div class="page-hero-copy">
        <div class="section-mark"><h1>Our Services</h1></div>
        <p>End-to-end IT and digital work for US small businesses. The website is the front door. These are the rooms behind it.</p>
      </div>
    </header>
    <section class="page scene">
      <div class="wrap service-grid">
        <article class="service tilt" id="web"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="6" width="24" height="16" rx="2"/><path d="M4 11h24M12 26h8M16 22v4"/></svg><h3>Web Design &amp; Development</h3><p>Custom sites with a clear story, a fast load, and a layout your team can keep current.</p></article>
        <article class="service tilt" id="commerce"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 10h20l-2 12H8L6 10z"/><path d="M11 10l1-4h8l1 4"/><circle cx="12" cy="25" r="1.4"/><circle cx="21" cy="25" r="1.4"/></svg><h3>E-Commerce</h3><p>Catalogs and checkout flows that make it easy for a customer to understand the offer and buy.</p></article>
        <article class="service tilt" id="transform"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 22c4-8 8-8 10-2s6 6 10-6"/><path d="M6 12h6M20 20h6"/></svg><h3>Digital Transformation</h3><p>We replace scattered tools and manual handoffs with a simpler way of working online.</p></article>
        <article class="service tilt" id="ai"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="16" cy="16" r="4"/><path d="M16 4v4M16 24v4M4 16h4M24 16h4M7.5 7.5l2.8 2.8M21.7 21.7l2.8 2.8M7.5 24.5l2.8-2.8M21.7 10.3l2.8-2.8"/></svg><h3>AI &amp; Automation</h3><p>Practical automation for follow-up, intake, and the repetitive steps around a sale.</p></article>
        <article class="service tilt" id="cloud"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 24h12a5 5 0 0 0 .4-10 7 7 0 0 0-13.4 2A4.5 4.5 0 0 0 10 24z"/></svg><h3>Cloud</h3><p>Hosting, storage, and access set up so the site and the files behind it stay available.</p></article>
        <article class="service tilt" id="seo"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="14" cy="14" r="6"/><path d="M18.5 18.5 26 26"/><path d="M8 14h12"/></svg><h3>SEO &amp; Digital Marketing</h3><p>On-page search foundations and campaign pages that match how people actually look for you.</p></article>
        <article class="service tilt" id="crm"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="5" y="7" width="22" height="16" rx="2"/><path d="M5 13h22M11 19h4"/></svg><h3>CRM &amp; ERP</h3><p>A cleaner path from a website inquiry into the system your team already uses to serve customers.</p></article>
        <article class="service tilt" id="security"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M16 4l10 4v8c0 6-4.2 9.5-10 12-5.8-2.5-10-6-10-12V8l10-4z"/><path d="M12 16l2.5 2.5L20 13"/></svg><h3>Cybersecurity</h3><p>Sensible hardening for a small-business site: access, updates, backups, and the basics of care.</p></article>
        <article class="service tilt" id="consult"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="16" cy="12" r="4"/><path d="M7 26c1.5-4 4.2-6 9-6s7.5 2 9 6"/></svg><h3>IT Consulting</h3><p>A straight recommendation when you need to choose a platform, a vendor, or a first project.</p></article>
      </div>
    </section>
    <section class="band scene" id="why">
      <div class="wrap">
        <div class="section-head">
          <div class="section-mark swing"><h2>Why Choose Ideentrix?</h2></div>
          <p class="lede">A calm partner for the website and the work around it. Plain language, a visible plan, and a launch you can stand behind.</p>
        </div>
        <!-- PLACEHOLDER STATS: 500+, 1,000+, 10+, and 98% are design placeholders, not verified Ideentrix figures. Replace them with real numbers before launch. -->
        <div class="why">
          <div>
            <div class="stat-grid">
              <article class="stat"><b data-count="500" data-suffix="+">500+</b><span>Clients</span></article>
              <article class="stat"><b data-count="1000" data-suffix="+">1,000+</b><span>Projects</span></article>
              <article class="stat"><b data-count="10" data-suffix="+">10+</b><span>Years</span></article>
              <article class="stat"><b data-count="98" data-suffix="%">98%</b><span>Satisfaction</span></article>
            </div>
            <p class="placeholder-note">These figures are placeholders for the design prototype. Replace them with verified numbers before launch.</p>
          </div>
          <div class="snowman-wrap" aria-hidden="true">
            <div class="snowman" role="img" aria-label="Snowman waving">
              <div class="ball base"></div>
              <div class="ball mid"></div>
              <div class="ball head"></div>
              <div class="hat"></div>
              <div class="scarf"></div>
              <div class="nose"></div>
              <div class="eye l"></div>
              <div class="eye r"></div>
            </div>
          </div>
        </div>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php';
