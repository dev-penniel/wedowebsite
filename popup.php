
<?php

header('Content-Type: application/json; charset=UTF-8');

function respond(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, [
        'success' => false,
        'message' => 'Method not allowed.'
    ]);
}

$firstName = trim($_POST['first_name'] ?? '');
$lastName  = trim($_POST['last_name'] ?? '');
$businessName = trim($_POST['business_name'] ?? '');
$website   = trim($_POST['website'] ?? '');
$email     = trim($_POST['email'] ?? '');
$phone     = trim($_POST['phone'] ?? '');
$website   = trim($_POST['website'] ?? ''); // Honeypot

// Basic spam protection.
if ($website !== '') {
    respond(200, [
        'success' => true,
        'message' => 'Thank you! Your enquiry has been received.'
    ]);
}

if (!$firstName || !$lastName || !$email || !$phone) {
    respond(422, [
        'success' => false,
        'message' => 'Please complete all fields.'
    ]);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(422, [
        'success' => false,
        'message' => 'Please enter a valid email address.'
    ]);
}

if (strlen($firstName) > 100 || strlen($lastName) > 100 ||
    strlen($email) > 254 || strlen($phone) > 30) {
    respond(422, [
        'success' => false,
        'message' => 'One or more fields are too long.'
    ]);
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$recipientEmail = 'info@wedocollective.co.za';

$fullName = $firstName . ' ' . $lastName;

$subject = 'New ChatGPT Verification Enquiry - WeDo Collective';

$htmlMessage = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="margin:0;padding:20px;background:#f4f4f4;font-family:Arial,sans-serif;">
    <div style="max-width:600px;margin:auto;background:#fff;">
        <div style="padding:20px;background:#171717;color:#fff;">
            <h2 style="margin:0;">WeDo Collective</h2>
            <p style="margin:5px 0 0;color:#ccc;">New ChatGPT Verification Enquiry</p>
        </div>

        <div style="padding:25px;">
            <h3 style="color:#171717;">New service enquiry received</h3>

            <table width="100%" cellpadding="10" cellspacing="0"
                style="border-collapse:collapse;">
                <tr>
                    <td style="border-bottom:1px solid #eee;color:#777;">Full Name</td>
                    <td style="border-bottom:1px solid #eee;">' . e($fullName) . '</td>
                </tr>
                <tr>
                    <td style="border-bottom:1px solid #eee;color:#777;">Email</td>
                    <td style="border-bottom:1px solid #eee;">' . e($email) . '</td>
                </tr>
                <tr>
                    <td style="border-bottom:1px solid #eee;color:#777;">Business Name</td>
                    <td style="border-bottom:1px solid #eee;">' . e($businessName) . '</td>
                </tr>
                <tr>
                    <td style="border-bottom:1px solid #eee;color:#777;">Website</td>
                    <td style="border-bottom:1px solid #eee;">' . e($website) . '</td>
                </tr>
                <tr>
                    <td style="border-bottom:1px solid #eee;color:#777;">Contact Number</td>
                    <td style="border-bottom:1px solid #eee;">' . e($phone) . '</td>
                </tr>
            </table>
        </div>

        <div style="padding:15px;background:#171717;text-align:center;color:#ccc;font-size:12px;">
            &copy; WeDo Collective
        </div>
    </div>
</body>
</html>';

$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/html; charset=UTF-8',
    'From: WeDo Collective <no-reply@wedocollective.co.za>',
    'Reply-To: ' . $email,
    'X-Mailer: PHP/' . phpversion(),
];

$sent = mail(
    $recipientEmail,
    $subject,
    $htmlMessage,
    implode("\r\n", $headers)
);

if (!$sent) {
    respond(500, [
        'success' => false,
        'message' => 'Unable to submit your enquiry. Please try again.'
    ]);
}

respond(200, [
    'success' => true,
    'message' => 'Thank you! Your enquiry has been received. Our team will be in touch.'
]);
