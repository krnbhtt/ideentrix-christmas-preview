<?php
declare(strict_types=1);
$page = 'portfolio';
require __DIR__ . '/includes/header.php';
?>
<header class="page-hero">
      <div class="page-hero-copy">
        <div class="section-mark"><h1>Portfolio</h1></div>
        <p>Concept layouts for the kinds of sites we design. These are not client projects and not performance claims.</p>
      </div>
    </header>
    <section class="page scene">
      <div class="wrap concept-grid">
        <article class="concept tilt">
          <p class="label">Concept layout</p>
          <div class="browser" aria-hidden="true">
            <div class="chrome"><i></i><i></i><i></i></div>
            <div class="mini mini-bakery"><div class="mini-hero">Morning bake</div><div class="mini-row"><span></span><span></span><span></span></div></div>
          </div>
          <h2>Neighborhood bakery</h2>
          <p>A warm homepage, a menu, and a way to order ahead. Built for a shop that wants to look as good online as it does on the street.</p>
        </article>
        <article class="concept tilt">
          <p class="label">Concept layout</p>
          <div class="browser" aria-hidden="true">
            <div class="chrome"><i></i><i></i><i></i></div>
            <div class="mini mini-clinic"><div class="mini-hero">Care, nearby</div><div class="mini-row"><span></span><span></span><span></span></div></div>
          </div>
          <h2>Local clinic</h2>
          <p>Services, providers, and a clear way to request a visit. Calm type, obvious next steps, and a phone number that is easy to tap.</p>
        </article>
        <article class="concept tilt">
          <p class="label">Concept layout</p>
          <div class="browser" aria-hidden="true">
            <div class="chrome"><i></i><i></i><i></i></div>
            <div class="mini mini-home"><div class="mini-hero">Home, handled</div><div class="mini-row"><span></span><span></span><span></span></div></div>
          </div>
          <h2>Home services</h2>
          <p>Service areas, a short proof of work, and a request form that lands with the person who schedules the crew.</p>
        </article>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php';
