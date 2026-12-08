# Ideentrix holiday campaign site

A static, multi-page marketing prototype for the Ideentrix campaign **This Christmas, Build a Website That Shines**, which switches its headlines to **New Year, New Website** in January. It is plain HTML, CSS, and JavaScript. Upload the folder to Hostinger shared hosting and it runs. There is no Node build, no bundler, and no `npm install`.

## Pages

| File | What it is |
| --- | --- |
| `index.html` | Home: parallax village, Santa flight, packages, scratch card, process, campaign film |
| `packages.html` | Package details and premium add-ons |
| `services.html` | Nine services and the “Why Choose Ideentrix?” figures |
| `portfolio.html` | Concept layouts (not client case studies) |
| `about.html` | Who we are and values |
| `contact.html` | Inquiry form and studio details |
| `contact.php` | Form handler. The only server file |

Shared files live in `css/`, `js/`, and `assets/`.

## Deploy to Hostinger

1. In hPanel, open **Files → File Manager** for the site (or connect with FTP).
2. Open `public_html` for the domain. If an old site is there, move it aside first.
3. Upload **the contents** of this folder (the HTML files, `css`, `js`, `assets`, `contact.php`, and `.htaccess`) straight into `public_html`. Do not upload the parent folder as an extra directory, or the site will live at `yourdomain.com/folder/`.
4. Confirm PHP is enabled for the site. It is the default on Hostinger shared hosting.
5. Visit the domain. The home page should load with snow, and the contact form should post to `contact.php`.

`contact.php` sends mail with PHP `mail()` to `hello@ideentrix.com`. On Hostinger that usually requires a real mailbox on the same domain, and the From address often has to be a mailbox on that domain too. Edit the `$recipient` and `$from` lines at the top of `contact.php` before launch.

If mail is not configured, the script still returns success with `"mailed": false`. The page tells the visitor to also write to hello@ideentrix.com. If the file is opened somewhere PHP does not run, the form does not pretend the message was sent.

You can preview locally with any static server. PHP is only required to exercise the mail handler:

```bash
php -S localhost:8080
```

## Libraries

Loaded from a CDN. Nothing is bundled.

- [GSAP 3.12.7](https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js) and ScrollTrigger, for the sleigh, scroll reveals, the string of lights, and the count-up.
- [Three.js 0.160.0](https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js), for the small spinning gift on the home hero. If the module fails to load, the canvas is removed and the rest of the page still works.
- [Google Fonts](https://fonts.google.com/) Fraunces and Outfit.

Parallax on the hero uses CSS scroll-driven animations where the browser supports them, and GSAP where it does not. Snow and the scratch-off foil are canvas. Card tilt is CSS 3D. There is no Lottie file; the motion is drawn here.

## Motion and accessibility

- A **Pause / Play** control stops snow, the button shimmer, the snowman’s wave, twinkling stars, and the hero ornament.
- `prefers-reduced-motion: reduce` leaves content in its final state (packages open, lights on, numbers shown) and does not run the flight, snow, or confetti.
- The scratch card can be cleared with a pointer or with the **Reveal offer** button.
- Package prices are intentionally absent. The only offer line is the scratch-card placeholder **Upto 50% OFF**.

## Placeholder content — replace before launch

These are design stand-ins, not verified facts:

- **Why Choose Ideentrix** on `services.html`: 500+ clients, 1,000+ projects, 10+ years, 98% satisfaction. The same note is in an HTML comment above that block and in the caption under the figures.
- **Contact details:** hello@ideentrix.com is the public address used in the prototype. The phone `(000) 000-0000` and the street address are marked placeholder on the page.
- **Portfolio** cards are concept layouts, not client work.
- The scratch-card line is a campaign placeholder. Confirm any real promotion in writing before you publish it.

In January (the visitor’s local month), headlines switch to New Year, New Website and the sleigh is hidden. December through November show the Christmas campaign, including a line that points ahead to January.

## Artwork

Hero, banner, storefront, village scenes, sleigh, trees, open gift boxes, snowman, scratch-hand, and the laptop still-life are original generated scenes, saved as WebP. Cut-out art uses a transparent background. The Ideentrix logo is the supplied dark-background mark, also saved as WebP. Section backgrounds below the hero are those snowy scenes, with a snow drift between them.
