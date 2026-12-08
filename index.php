<?php
declare(strict_types=1);
$page = 'home';
require __DIR__ . '/includes/header.php';
?>
<section class="hero" aria-label="Holiday campaign">
      <div class="layer layer-sky" aria-hidden="true">
        <div class="scroll-layer">
          <div class="stars"></div>
          <div class="stars-b"></div>
        </div>
      </div>
      <div class="layer layer-village" aria-hidden="true">
        <div class="scroll-layer">
          <div class="mouse-layer">
            <div class="glow-ground"></div>
            <div class="village">
              <div class="house"></div>
              <div class="house tall"></div>
              <div class="house church"><span class="spire"></span></div>
              <div class="house wide"></div>
              <div class="house"></div>
              <div class="house tall"></div>
            </div>
          </div>
        </div>
      </div>
      <div class="layer layer-trees" aria-hidden="true">
        <div class="scroll-layer">
          <div class="mouse-layer">
            <div class="pine pine-a"><i></i><i></i><i></i><i></i><span class="lights"></span></div>
            <div class="pine pine-b"><i></i><i></i><i></i><i></i><span class="lights"></span></div>
          </div>
        </div>
      </div>
      <div class="layer layer-snow" aria-hidden="true"></div>
      <div class="spark-layer" aria-hidden="true"></div>
      <div class="santa-scroll xmas-only" aria-hidden="true">
        <div class="santa-fly">
          <div class="sleigh">
            <div class="sack"></div>
            <div class="body"></div>
            <div class="rail"></div>
            <div class="deer"></div>
          </div>
        </div>
      </div>
      <div class="ornament" aria-hidden="true">
        <div class="gift-spin">
          <div class="lid"></div>
          <div class="bow"></div>
          <div class="cube"></div>
        </div>
      </div>
      <div class="hero-copy">
        <a class="brand-mark" href="index.php" aria-label="Ideentrix home">
          <img src="assets/logo.webp" alt="" width="520" height="416">
          <span>Ideentrix</span>
        </a>
        <p class="eyebrow">US small-business campaign</p>
        <h1>
          <span class="xmas-only">This Christmas,<br>Build a Website<br>That Shines!</span>
          <span class="ny-only">New Year,<br>New Website</span>
        </h1>
        <p class="sub xmas-only">Unwrap a fast, clear website for your business. See a free preview before you decide to build.</p>
        <p class="sub ny-only">Open the year with a site your customers can trust. See a free preview, then launch with a team that stays through go-live.</p>
        <div class="hero-actions">
          <button type="button" class="btn btn-gold" data-open="preview">Get Your Free Preview</button>
          <button type="button" class="btn btn-ghost" data-open="video"><span class="play-ico" aria-hidden="true"></span> Watch Video</button>
        </div>
        <p class="season-note xmas-only">In January this campaign becomes <strong>New Year, New Website</strong>.</p>
        <p class="season-note ny-only">The holiday lights come down. The standard for your website does not.</p>
      </div>
    </section>

    <section class="band packages scene" id="packages">
      <div class="wrap">
        <div class="section-head">
          <div class="section-mark swing"><h2>Our Packages</h2></div>
          <p class="lede">Three ways to show up online. Names and what is included — we talk through a fit on a free preview, with no price list on this page.</p>
        </div>
        <div class="package-layout">
          <div class="present-grid">
            <article class="present" data-tone="red" id="starter">
              <div class="present-scene">
                <div class="gift-base" aria-hidden="true"><div class="lid"></div><div class="box"></div></div>
                <div class="pop-card tilt">
                  <h3>Starter Website</h3>
                  <p class="for">A clear first impression for a new or local business.</p>
                  <ul>
                    <li>A focused set of pages for your offer</li>
                    <li>Mobile-ready layout</li>
                    <li>Contact form and click-to-call</li>
                    <li>Foundational on-page search setup</li>
                    <li>A guided launch</li>
                  </ul>
                  <div class="card-actions">
                    <a class="btn btn-line" href="packages.php#starter">Know More</a>
                    <button type="button" class="btn btn-gold" data-open="preview">Get Your Free Preview</button>
                  </div>
                </div>
              </div>
            </article>
            <article class="present" data-tone="green" id="business">
              <div class="present-scene">
                <div class="gift-base" aria-hidden="true"><div class="lid"></div><div class="box"></div></div>
                <div class="pop-card tilt">
                  <p class="badge">Most Popular</p>
                  <h3>Business Website</h3>
                  <p class="for">For a growing local business that needs room to expand.</p>
                  <ul>
                    <li>Everything in Starter</li>
                    <li>More pages, plus a news or blog structure</li>
                    <li>A stronger custom visual system</li>
                    <li>Analytics connected before launch</li>
                    <li>A performance pass</li>
                  </ul>
                  <div class="card-actions">
                    <a class="btn btn-line" href="packages.php#business">Know More</a>
                    <button type="button" class="btn btn-gold" data-open="preview">Get Your Free Preview</button>
                  </div>
                </div>
              </div>
            </article>
            <article class="present" data-tone="blue" id="growth">
              <div class="present-scene">
                <div class="gift-base" aria-hidden="true"><div class="lid"></div><div class="box"></div></div>
                <div class="pop-card tilt">
                  <h3>Growth Website</h3>
                  <p class="for">For a business ready to sell, book, and measure.</p>
                  <ul>
                    <li>Everything in Business</li>
                    <li>Structure for bookings, a catalog, or a store</li>
                    <li>Landing pages for campaigns</li>
                    <li>A clean handoff into your CRM</li>
                    <li>Search and conversion guidance</li>
                  </ul>
                  <div class="card-actions">
                    <a class="btn btn-line" href="packages.php#growth">Know More</a>
                    <button type="button" class="btn btn-gold" data-open="preview">Get Your Free Preview</button>
                  </div>
                </div>
              </div>
            </article>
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

    <section class="band scene" id="scratch">
      <div class="wrap scratch-layout">
        <div class="scratch-copy">
          <div class="section-mark swing"><h2>Scratch &amp; Win</h2></div>
          <p>Scratch the gold foil to reveal a seasonal offer for your free preview. It is a campaign placeholder, not a published discount, until Ideentrix confirms it in writing.</p>
          <button type="button" class="btn btn-ghost" id="revealOffer">Reveal offer</button>
          <p class="sr-only" id="scratchStatus" aria-live="polite"></p>
        </div>
        <div class="gold-frame">
          <div class="scratch-card" id="scratchCard">
            <div class="prize">
              <p class="prize-kicker"><span class="xmas-only">Your Christmas offer</span><span class="ny-only">Your New Year offer</span></p>
              <p class="prize-value">Upto<br>50% OFF</p>
              <p class="prize-note">Placeholder offer for this prototype. Confirm any promotion in writing before launch.</p>
            </div>
            <canvas id="scratchCanvas" aria-hidden="true"></canvas>
          </div>
          <div class="scratch-hand" aria-hidden="true"></div>
        </div>
      </div>
    </section>

    <section class="band process scene" id="process">
      <div class="wrap section-head">
        <div class="section-mark swing"><h2>Our Process</h2></div>
        <p class="lede">A simple path from the first conversation to a site you can run.</p>
      </div>
      <div class="lights" aria-hidden="true">
        <span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span>
      </div>
      <ol class="steps wrap">
        <li class="step">
          <div class="num">1</div>
          <h3>Discover</h3>
          <p>We learn your offer, your customers, and what the site has to do.</p>
        </li>
        <li class="step">
          <div class="num">2</div>
          <h3>Design</h3>
          <p>We shape a look that feels like your brand and reads clearly on a phone.</p>
        </li>
        <li class="step">
          <div class="num">3</div>
          <h3>Build</h3>
          <p>We develop a fast site your team can edit without a developer on call.</p>
        </li>
        <li class="step">
          <div class="num">4</div>
          <h3>Launch</h3>
          <p>We test, refine, and put you live with the basics of search and measurement in place.</p>
        </li>
      </ol>
    </section>

    <section class="cta-band">
      <div class="cta-layout wrap">
        <div class="device" aria-hidden="true">
          <div class="gifts">
            <span></span><span></span><span></span>
          </div>
        </div>
        <div class="cta-copy">
          <h2 class="xmas-only">Make this Christmas count for your business!</h2>
          <h2 class="ny-only">Start the year with a website you are proud of.</h2>
          <p>Tell us about the business. We will reply with a free preview and a clear plan.</p>
          <button type="button" class="btn btn-gold" data-open="preview">Get Your Free Preview</button>
        </div>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php';
