<?php
// Receives the "Register interest" form on index.html and emails it to the
// AAI mailbox. Runs on the IONOS webspace (PHP mail()). Answers with JSON.
header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');

$TO   = 'info@asianaviationinstitute.com';
$FROM = 'info@asianaviationinstitute.com';

function done($ok, $code = 200, $err = '') {
  http_response_code($code);
  echo json_encode($ok ? ['ok' => true] : ['ok' => false, 'error' => $err]);
  exit;
}
function field($k, $max) {
  $v = isset($_POST[$k]) ? trim((string)$_POST[$k]) : '';
  $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v);
  return mb_substr($v, 0, $max);
}
function oneline($s) { return trim(preg_replace('/[\r\n]+/', ' ', $s)); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') done(false, 405, 'POST only');

// Spam traps: a hidden field people never fill in, and a minimum fill time.
if (field('website', 200) !== '') done(true);
$t = (int)field('t', 20);
if ($t > 0 && (time() * 1000 - $t) < 3000) done(true);

$name    = oneline(field('name', 120));
$email   = oneline(field('email', 200));
$org     = oneline(field('org', 200));
$country = oneline(field('country', 100));
$aud     = oneline(field('aud', 100));
$msg     = field('msg', 5000);
$consent = field('consent', 5);

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) done(false, 400, 'Please add your name and a valid email address.');
if ($consent !== '1') done(false, 400, 'Please tick the consent box so we can reply.');
if ($aud === '') $aud = 'Not given';

$subject = 'AAI interest: ' . $aud . ($org !== '' ? ' (' . $org . ')' : '');
$body = "New enquiry from the AAI website (asianaviationinstitute.com)\n\n"
      . "Name: $name\nEmail: $email\nOrganisation: " . ($org ?: '-') . "\nCountry: " . ($country ?: '-')
      . "\nInterested as: $aud\n\nMessage:\n" . ($msg !== '' ? $msg : '-')
      . "\n\nConsent to be contacted given on the form (PDPA).\nReply to this email to answer $name directly.\n";

$headers = [
  'From: Asian Aviation Institute website <' . $FROM . '>',
  'Reply-To: ' . $email,
  'MIME-Version: 1.0',
  'Content-Type: text/plain; charset=UTF-8',
  'Content-Transfer-Encoding: 8bit',
  'X-Mailer: AAI website',
];

$ok = mail($TO, mb_encode_mimeheader($subject, 'UTF-8'), $body, implode("\r\n", $headers), '-f' . $FROM);
if (!$ok) done(false, 500, 'mail failed');
done(true);
