<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed."]);
    exit();
}

// ─── Parse Input ────────────────────────────────────────
$inputJSON = file_get_contents('php://input');
$input     = json_decode($inputJSON, true);
if (!$input) $input = $_POST;

$name    = isset($input['name'])    ? trim(strip_tags($input['name']))                          : '';
$email   = isset($input['email'])   ? filter_var(trim($input['email']), FILTER_VALIDATE_EMAIL)  : false;
$message = isset($input['message']) ? trim(htmlspecialchars($input['message']))                 : '';

if (empty($name) || !$email || empty($message)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Please fill out all fields correctly."]);
    exit();
}

// ─── Extract First Name ─────────────────────────────────
$firstName = trim(explode(' ', $name)[0]);

// ─── Gmail Credentials ──────────────────────────────────
$toEmail     = 'muhammadfiaz1329@gmail.com';
$fromEmail   = 'muhammadfiaz1329@gmail.com';
$appPassword = 'wxabzaammylasyqd';

// ─── Build Email Content ────────────────────────────────
$subject  = "\xF0\x9F\x93\xA9 {$firstName} | New Portfolio Contact Message";
$date     = date('r');
$msgId    = '<' . uniqid('portfolio_', true) . '@portfolio.local>';

$bodyHtml = "
<div style='font-family: Arial, sans-serif; padding: 20px; color: #333; max-width: 600px;'>
    <h2 style='color: #cc0000;'>New Message from Portfolio Website</h2>
    <hr style='border: 0; border-top: 1px solid #ccc;' />
    <p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>
    <p><strong>Email:</strong> <a href='mailto:" . htmlspecialchars($email) . "'>" . htmlspecialchars($email) . "</a></p>
    <p><strong>Message:</strong></p>
    <div style='background-color: #f9f9f9; padding: 15px; border-left: 4px solid #cc0000;'>
        " . nl2br($message) . "
    </div>
    <br />
    <p style='font-size: 12px; color: #777;'>Reply directly to this email to respond to " . htmlspecialchars($name) . ".</p>
</div>
";

// ─── Build Raw Email (RFC 2822) ──────────────────────────
$emailRaw =
    "Date: {$date}\r\n" .
    "Message-ID: {$msgId}\r\n" .
    "From: {$firstName} <{$fromEmail}>\r\n" .
    "Reply-To: {$name} <{$email}>\r\n" .
    "To: {$toEmail}\r\n" .
    "Subject: {$subject}\r\n" .
    "MIME-Version: 1.0\r\n" .
    "Content-Type: text/html; charset=UTF-8\r\n" .
    "Content-Transfer-Encoding: 8bit\r\n" .
    "\r\n" .
    $bodyHtml;

// ─── Send via cURL SMTPS ─────────────────────────────────
$payloadBuffer = $emailRaw;   // separate variable for closure
$payloadSize   = strlen($emailRaw);

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => 'smtps://smtp.gmail.com:465',
    CURLOPT_MAIL_FROM      => "<{$fromEmail}>",
    CURLOPT_MAIL_RCPT      => ["<{$toEmail}>"],
    CURLOPT_USERNAME       => $fromEmail,
    CURLOPT_PASSWORD       => $appPassword,
    CURLOPT_USE_SSL        => CURLUSESSL_ALL,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
    CURLOPT_UPLOAD         => true,
    CURLOPT_INFILESIZE     => $payloadSize,   // ← required: prevents timeout
    CURLOPT_CONNECTTIMEOUT => 15,
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_READFUNCTION   => function ($ch, $fd, $length) use (&$payloadBuffer) {
        $chunk         = substr($payloadBuffer, 0, $length);
        $payloadBuffer = substr($payloadBuffer, $length);
        return $chunk;
    },
]);

$success   = curl_exec($ch);
$curlError = curl_error($ch);
$curlErrNo = curl_errno($ch);
curl_close($ch);

// ─── Response ────────────────────────────────────────────
if ($success) {
    http_response_code(200);
    echo json_encode([
        "status"  => "success",
        "message" => "Thank you for reaching out! Your message has been sent successfully.",
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status"  => "error",
        "message" => "Message could not be sent. Error: " . ($curlError ?: "Unknown cURL error #{$curlErrNo}"),
    ]);
}
