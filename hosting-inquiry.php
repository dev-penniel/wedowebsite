<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');

function respond(int $status, array $data): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, ['success' => false, 'message' => 'This request method is not allowed.']);
}

// Spam trap: real website details are collected in the separate "website" field.
if (!empty($_POST['website_check'] ?? '')) {
    respond(200, ['success' => true, 'message' => 'Thank you. Your enquiry has been received.']);
}

$clean = static function (string $key, int $max): string {
    $value = trim((string) ($_POST[$key] ?? ''));
    $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value) ?? '';
    return function_exists('mb_substr') ? mb_substr($value, 0, $max) : substr($value, 0, $max);
};

$firstName = $clean('first_name', 80);
$lastName = $clean('last_name', 80);
$businessName = $clean('business_name', 120);
$email = $clean('email', 190);
$phone = $clean('phone', 30);
$website = $clean('website', 255);

if ($firstName === '' || $lastName === '' || $email === '' || $phone === '') {
    respond(422, ['success' => false, 'message' => 'Please complete all required fields.']);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(422, ['success' => false, 'message' => 'Please enter a valid email address.']);
}
if ($website !== '' && (!filter_var($website, FILTER_VALIDATE_URL) || !in_array(strtolower((string) parse_url($website, PHP_URL_SCHEME)), ['http', 'https'], true))) {
    respond(422, ['success' => false, 'message' => 'Please enter a valid website URL, including https://.']);
}

$to = 'support@wedocollective.co.za';
$subject = 'New Hosting Enquiry - WeDo Collective';
$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$rows = [
    'First name' => $firstName,
    'Last name' => $lastName,
    'Business name' => $businessName !== '' ? $businessName : 'Not provided',
    'Email' => $email,
    'Contact number' => $phone,
    'Website' => $website !== '' ? $website : 'Not provided',
];
$tableRows = '';
foreach ($rows as $label => $value) {
    $tableRows .= '<tr><td style="padding:12px;border-bottom:1px solid #eee;color:#777;width:36%">' . $escape($label) . '</td><td style="padding:12px;border-bottom:1px solid #eee;color:#111">' . $escape($value) . '</td></tr>';
}
$body = '<!doctype html><html><body style="margin:0;background:#f4f2ed;padding:32px;font-family:Arial,sans-serif;color:#111"><div style="max-width:620px;margin:auto;background:#fff;border-radius:12px;overflow:hidden"><div style="background:#11110f;padding:26px 30px;color:#fff"><div style="font-size:11px;letter-spacing:2px;color:#fb5c18;font-weight:bold">WEDO COLLECTIVE</div><h1 style="font-size:23px;margin:12px 0 0">New hosting enquiry</h1></div><div style="padding:26px 30px"><p style="color:#666;line-height:1.6">A new hosting interest form has been submitted.</p><table style="width:100%;border-collapse:collapse;font-size:14px">' . $tableRows . '</table></div></div></body></html>';

$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/html; charset=UTF-8',
    'From: WeDo Collective <no-reply@wedocollective.co.za>',
    'Reply-To: ' . $email,
];


if (!mail($to, $subject, $body, implode("\r\n", $headers))) {
    respond(500, ['success' => false, 'message' => 'We could not send your enquiry right now. Please try again later or email info@wedocollective.co.za.']);
}

respond(200, ['success' => true, 'message' => 'Thank you for your interest in hosting with WeDo. Our team will contact you soon.']);
