<?php
/**
 * Ideentrix holiday site contact handler.
 * Works on Hostinger shared hosting (PHP). If this file is not executed,
 * the front end shows a graceful message instead of pretending mail was sent.
 *
 * Set $recipient to a mailbox on this domain before launch.
 * Leave it empty to accept the form without calling mail().
 */
declare(strict_types=1);

ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$recipient = 'hello@ideentrix.com';
$from = 'hello@ideentrix.com';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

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
