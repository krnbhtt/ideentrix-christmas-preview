<?php
declare(strict_types=1);
?>
  </main>

  <footer class="site-footer">
    <div class="wrap footer-grid">
      <div>
        <img class="footer-logo" src="assets/logo.webp" alt="" width="520" height="416" loading="lazy">
        <p class="tagline">IDEAS · INNOVATION · IMPACT</p>
      </div>
      <div>
        <h2>Explore</h2>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="packages.php">Packages</a></li>
          <li><a href="portfolio.php">Portfolio</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
      <div>
        <h2>Services</h2>
        <ul>
          <li><a href="services.php#web">Web design &amp; development</a></li>
          <li><a href="services.php#commerce">E-commerce</a></li>
          <li><a href="services.php#ai">AI &amp; automation</a></li>
          <li><a href="services.php#seo">SEO &amp; digital marketing</a></li>
          <li><a href="services.php#security">Cybersecurity</a></li>
        </ul>
      </div>
      <div>
        <h2>Contact</h2>
        <ul>
          <li><a href="mailto:hello@ideentrix.com">hello@ideentrix.com</a></li>
          <li>Phone (placeholder): (000) 000-0000</li>
          <li>Address (placeholder): 123 Example Street, Suite 100, City, ST 00000</li>
        </ul>
      </div>
    </div>
    <p class="legal">© <?= date('Y') ?> Ideentrix. All rights reserved. <span class="xmas-only">Campaign: This Christmas, Build a Website That Shines.</span><span class="ny-only">Campaign: New Year, New Website.</span></p>
  </footer>

  <dialog class="modal" id="previewDialog" aria-labelledby="previewTitle">
    <div class="modal-card">
      <div class="modal-head">
        <h2 id="previewTitle">Get your free preview</h2>
        <button type="button" class="close-x" data-close>Close</button>
      </div>
      <p class="hint">Tell us what you sell and who it is for. We will use this to sketch a preview. No package prices are collected here.</p>
      <form class="inquiry form-grid" action="contact.php" method="post">
        <input type="hidden" name="source" value="preview">
        <div class="hp" aria-hidden="true"><label>Company website<input name="company_website" tabindex="-1" autocomplete="off"></label></div>
        <label>Name<input name="name" autocomplete="name" required></label>
        <label>Email<input name="email" type="email" autocomplete="email" required></label>
        <label>Business name<input name="business" autocomplete="organization"></label>
        <label>What should the preview focus on?<textarea name="message" required></textarea></label>
        <button type="submit" class="btn btn-gold">Request my preview</button>
        <p class="form-status" role="status"></p>
      </form>
    </div>
  </dialog>

  <dialog class="modal" id="videoDialog" aria-labelledby="videoTitle">
    <div class="modal-card player-card">
      <div class="modal-head">
        <h2 id="videoTitle">Campaign film</h2>
        <button type="button" class="close-x" data-close>Close</button>
      </div>
      <p class="hint">A short motion preview made on this page. No external video is loaded.</p>
      <div class="stage" id="reel">
        <div class="captions">
          <p class="cap" style="--i:0">This Christmas, build a website that shines.</p>
          <p class="cap" style="--i:1">Starter, Business, and Growth — a fit, not a price tag.</p>
          <p class="cap" style="--i:2">Discover, design, build, launch.</p>
          <p class="cap" style="--i:3">In January: New Year, New Website.</p>
        </div>
      </div>
      <div class="bar" aria-hidden="true"><i></i></div>
      <button type="button" class="btn btn-gold" id="playReel" aria-pressed="false">Play</button>
    </div>
  </dialog>

  <canvas class="snow-canvas" id="snow" aria-hidden="true"></canvas>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js" defer></script>
  <script src="js/snow.js" defer></script>
  <script src="js/ui.js" defer></script>
  <script src="js/motion.js" defer></script>
</body>
</html>
