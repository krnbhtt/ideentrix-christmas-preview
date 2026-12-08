<?php
/**
 * Contact page + form handler for the Ideentrix holiday site.
 * POST returns JSON for the front-end fetch() path (works on Hostinger PHP).
 * GET renders the contact page.
 */
declare(strict_types=1);

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    ini_set('display_errors', '0');
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');

    $recipient = 'hello@ideentrix.com';
    $from = 'hello@ideentrix.com';

    function field(string $key, int $max): string
    {
        $value = isset($_POST[$key]) ? trim((string) $_POST[$key]) : '';
        $value = str_replace(["\r", "\n"], ' ', $value);
        if (function_exists('mb_substr')) {
            return mb_substr($value, 0, $max);
        }
        return substr($value, 0, $max);
    }

    $trap = field('company_website', 200);
    if ($trap !== '') {
        echo json_encode(['ok' => true, 'mailed' => false]);
        exit;
    }

    $name = field('name', 120);
    $email = field('email', 160);
    $business = field('business', 160);
    $topic = field('topic', 80);
    $message = field('message', 2000);
    $source = field('source', 40);

    if ($name === '' || $message === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'error' => 'Please check your name, email, and message.']);
        exit;
    }

    $mailed = false;
    if ($recipient !== '' && filter_var($recipient, FILTER_VALIDATE_EMAIL) !== false) {
        $subject = 'Ideentrix website inquiry';
        $body = "Source: {$source}\nName: {$name}\nEmail: {$email}\nBusiness: {$business}\nTopic: {$topic}\n\n{$message}\n";
        $headers = 'From: ' . $from . "\r\n" . 'Reply-To: ' . $email . "\r\n" . 'Content-Type: text/plain; charset=UTF-8';
        $mailed = @mail($recipient, $subject, $body, $headers);
    }

    echo json_encode([
        'ok' => true,
        'mailed' => (bool) $mailed,
    ]);
    exit;
}

$page = 'contact';
require __DIR__ . '/includes/header.php';
?>
    <header class="page-hero">
      <div class="page-hero-copy">
        <div class="section-mark"><h1>Contact Us</h1></div>
        <p>Tell us about the business. We read every note and reply with the next step for a free preview.</p>
      </div>
    </header>
    <section class="page scene">
      <div class="wrap split">
        <form class="inquiry form-card form-grid" action="contact.php" method="post">
          <h2>Get in Touch</h2>
          <input type="hidden" name="source" value="contact">
          <div class="hp" aria-hidden="true"><label>Company website<input name="company_website" tabindex="-1" autocomplete="off"></label></div>
          <label>Name<input name="name" autocomplete="name" required></label>
          <label>Email<input name="email" type="email" autocomplete="email" required></label>
          <label>Business name<input name="business" autocomplete="organization"></label>
          <label>How can we help?
            <select name="topic">
              <option>New website</option>
              <option>Redesign</option>
              <option>Not sure yet</option>
            </select>
          </label>
          <label>Message<textarea name="message" required></textarea></label>
          <button type="submit" class="btn btn-gold">Send message</button>
          <p class="form-status" role="status"></p>
        </form>
        <aside class="detail-card">
          <h2>Studio details</h2>
          <p>Use these while the public listing is finalized. Phone and street address are placeholders.</p>
          <ul class="detail-list">
            <li><strong>Email</strong><br><a href="mailto:hello@ideentrix.com">hello@ideentrix.com</a></li>
            <li><strong>Phone (placeholder)</strong><br>(000) 000-0000</li>
            <li><strong>Address (placeholder)</strong><br>123 Example Street, Suite 100<br>City, ST 00000</li>
          </ul>
        </aside>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php';
