<?php
declare(strict_types=1);
$page = 'packages';
require __DIR__ . '/includes/header.php';
?>
<header class="page-hero">
      <div class="page-hero-copy">
        <div class="section-mark"><h1>Our Packages</h1></div>
        <p>Pick a starting point. We confirm scope on a free preview. This page lists what is included, not what it costs.</p>
      </div>
    </header>
    <section class="page packages scene">
      <div class="wrap present-grid">
        <article class="present" id="starter" data-tone="red">
          <div class="present-scene">
            <div class="gift-base" aria-hidden="true"><div class="lid"></div><div class="box"></div></div>
            <div class="pop-card tilt">
              <h3>Starter Website</h3>
              <p class="for">For a business that needs a credible home online.</p>
              <ul>
                <li>Homepage and the core pages a visitor expects</li>
                <li>Mobile-ready layout and readable type</li>
                <li>Contact form, map or service area, click-to-call</li>
                <li>Foundational titles, descriptions, and headings</li>
                <li>Launch checklist and a handoff</li>
              </ul>
              <button type="button" class="btn btn-gold" data-open="preview">Get Your Free Preview</button>
            </div>
          </div>
        </article>
        <article class="present" id="business" data-tone="green">
          <div class="present-scene">
            <div class="gift-base" aria-hidden="true"><div class="lid"></div><div class="box"></div></div>
            <div class="pop-card tilt">
              <p class="badge">Most Popular</p>
              <h3>Business Website</h3>
              <p class="for">For a company that is ready to look established.</p>
              <ul>
                <li>Everything in Starter</li>
                <li>A wider page set and a blog or news structure</li>
                <li>Custom visual system from your brand cues</li>
                <li>Analytics and search console connected</li>
                <li>Performance pass before launch</li>
              </ul>
              <button type="button" class="btn btn-gold" data-open="preview">Get Your Free Preview</button>
            </div>
          </div>
        </article>
        <article class="present" id="growth" data-tone="blue">
          <div class="present-scene">
            <div class="gift-base" aria-hidden="true"><div class="lid"></div><div class="box"></div></div>
            <div class="pop-card tilt">
              <h3>Growth Website</h3>
              <p class="for">For a business that wants the site to sell or book.</p>
              <ul>
                <li>Everything in Business</li>
                <li>Booking, catalog, or store-ready structure</li>
                <li>Campaign landing pages</li>
                <li>CRM handoff for new inquiries</li>
                <li>Search and conversion guidance, plus optional care</li>
              </ul>
              <button type="button" class="btn btn-gold" data-open="preview">Get Your Free Preview</button>
            </div>
          </div>
        </article>
      </div>
      <div class="wrap" style="margin-top:3rem">
        <div class="section-head">
          <div class="section-mark posted swing"><h2>Premium Add-ons</h2></div>
          <p class="lede">Add only what the business needs. Ask about these on your preview. None of them are priced on this site.</p>
        </div>
        <div class="addon-grid feature-addons">
          <article class="addon tilt">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 10h20l-2 12H8L6 10z"/><path d="M11 10l1-4h8l1 4"/></svg>
            <h3>E-Commerce Solutions</h3>
            <p>A catalog or checkout path that makes the offer easy to understand and buy.</p>
          </article>
          <article class="addon tilt">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="16" cy="16" r="4"/><path d="M16 5v3M16 24v3M5 16h3M24 16h3"/></svg>
            <h3>AI &amp; Automation</h3>
            <p>Follow-up, intake, and the repetitive steps around a sale, handled for you.</p>
          </article>
          <article class="addon tilt">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 22V12M13 22V8M20 22v-6M27 22V6"/></svg>
            <h3>Analytics &amp; Insights</h3>
            <p>See which pages and campaigns bring the right visits, before you spend more.</p>
          </article>
          <article class="addon tilt">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 24h12a5 5 0 0 0 .4-10 7 7 0 0 0-13.4 2A4.5 4.5 0 0 0 10 24z"/></svg>
            <h3>Cloud Solutions</h3>
            <p>Hosting and access set up so the site and the files behind it stay available.</p>
          </article>
        </div>
        <div class="addon-grid">
          <article class="addon tilt"><h3>Extra pages</h3><p>Locations, teams, case notes, or a longer services list.</p></article>
          <article class="addon tilt"><h3>Copywriting</h3><p>Plain-language pages written from a short interview with you.</p></article>
          <article class="addon tilt"><h3>Brand kit</h3><p>Color, type, and logo use pulled into a simple guide.</p></article>
          <article class="addon tilt"><h3>Booking or catalog</h3><p>A module so people can reserve time or browse what you sell.</p></article>
          <article class="addon tilt"><h3>Multilingual pages</h3><p>A second language for the pages that matter most.</p></article>
          <article class="addon tilt"><h3>Care plan</h3><p>Updates, a watch on uptime, and a named person after launch.</p></article>
          <article class="addon tilt"><h3>Speed &amp; security</h3><p>A hardening pass on performance, backups, and access.</p></article>
          <article class="addon tilt"><h3>Email capture</h3><p>A simple signup connected to the newsletter tool you already use.</p></article>
        </div>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php';
