# Ideentrix holiday campaign site

A multi-page marketing prototype for the Ideentrix campaign **This Christmas, Build a Website That Shines**, which switches its headlines to **New Year, New Website** in January. Pages are plain **PHP + CSS + JavaScript**. There is no Node build, no bundler, and no `npm install`. Shared chrome lives in `includes/`.

## Pages

| File | What it is |
| --- | --- |
| `index.php` | Home: code-drawn village, sleigh flight, packages, scratch card, process, campaign film |
| `packages.php` | Package details and premium add-ons |
| `services.php` | Nine services and the “Why Choose Ideentrix?” figures |
| `portfolio.php` | Concept layouts (not client case studies) |
| `about.php` | Who we are and values |
| `contact.php` | Contact page (GET) and inquiry form handler (POST JSON) |

Legacy `*.html` files redirect to the PHP pages. Shared files live in `includes/`, `css/`, `js/`, and `assets/`. Holiday scenery is drawn with CSS and a light canvas (snow, scratch foil). The only raster assets are the Ideentrix logo and favicon.

## Deploy to Hostinger

1. In hPanel, open **Files → File Manager** for the site (or connect with FTP).
2. Open `public_html` for the domain. If an old site is there, move it aside first.
3. Upload **the contents** of this folder (`*.php`, `includes/`, `css/`, `js/`, `assets/`, `.htaccess`) straight into `public_html`. Do not upload the parent folder as an extra directory.
4. Confirm PHP is enabled for the site (default on Hostinger shared hosting).
5. Visit the domain. The home page should load, and the contact form should post to `contact.php`.

`contact.php` sends mail with PHP `mail()` to `hello@ideentrix.com` on POST. On Hostinger that usually requires a real mailbox on the same domain. Edit the `$recipient` and `$from` lines near the top of the POST block in `contact.php` before launch.

If mail is not configured, the script still returns success with `"mailed": false`. The page tells the visitor to also write to hello@ideentrix.com.

Preview locally:

```bash
php -S localhost:8080
```

## Libraries

Loaded from a CDN. Nothing is bundled.

- [GSAP 3.12.7](https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js) and ScrollTrigger, for the sleigh, scroll reveals, the string of lights, and the count-up.
- [Google Fonts](https://fonts.google.com/) Fraunces and Manrope.

Parallax on the hero uses CSS scroll-driven animations where the browser supports them, and GSAP where it does not. Snow and the scratch-off foil are canvas. Card tilt is CSS 3D.

## Motion and accessibility

- A **Pause / Play** control stops snow, the button shimmer, the snowman’s wave, twinkling stars, and the hero ornament.
- `prefers-reduced-motion: reduce` leaves content in its final state and does not run the flight, snow, or confetti.
- The scratch card can be cleared with a pointer or with the **Reveal offer** button.
- Package prices are intentionally absent. The only offer line is the scratch-card placeholder **Upto 50% OFF**.

## Placeholder content — replace before launch

These are design stand-ins, not verified facts:

- **Why Choose Ideentrix** on `services.php`: 500+ clients, 1,000+ projects, 10+ years, 98% satisfaction.
- **Contact details:** hello@ideentrix.com is the public address used in the prototype. The phone `(000) 000-0000` and the street address are marked placeholder on the page.
- **Portfolio** cards are concept layouts, not client work.
- The scratch-card line is a campaign placeholder. Confirm any real promotion in writing before you publish it.

In January (the visitor’s local month), headlines switch to New Year, New Website and the sleigh is hidden.

## Artwork

Village houses, pines, sleigh, gift boxes, snowman, storefront, and device mockups are pure CSS. Stars, snow, and the scratch foil are canvas. The Ideentrix logo (`assets/logo.webp`) and favicon are the only image files.
