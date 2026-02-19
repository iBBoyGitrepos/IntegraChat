<?php
// webhook.php

// -----------------------------
// CONFIGURATION
// -----------------------------
define('VERIFY_TOKEN', 'IntegraChat_6kP9xT_27');  // safer token without # or !
define('LOG_FILE', __DIR__ . '/webhook.log');      // log file for debugging

// -----------------------------
// HELPER FUNCTION FOR LOGGING
// -----------------------------
function logWebhook($message) {
    $date = date('Y-m-d H:i:s');
    file_put_contents(LOG_FILE, "[$date] $message\n", FILE_APPEND);
}

// -----------------------------
// HANDLE VERIFICATION (GET REQUEST)
// -----------------------------
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $mode = $_GET['hub_mode'] ?? $_GET['hub.mode'] ?? '';
    $token = $_GET['hub_verify_token'] ?? $_GET['hub.verify_token'] ?? '';
    $challenge = $_GET['hub_challenge'] ?? $_GET['hub.challenge'] ?? '';

    if ($mode === 'subscribe' && $token === VERIFY_TOKEN) {
        logWebhook("Webhook Verified Successfully!");
        echo $challenge;
        http_response_code(200);
        exit;
    } else {
        logWebhook("Webhook Verification Failed! Token mismatch or invalid mode.");
        http_response_code(403);
        exit;
    }
}

// -----------------------------
// HANDLE INCOMING MESSAGES (POST REQUEST)
// -----------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    // Log full payload for debugging
    logWebhook("Incoming POST: " . $input);

    // Example: Process incoming message
    if (isset($data['entry'][0]['changes'][0]['value']['messages'][0])) {
        $messageObj = $data['entry'][0]['changes'][0]['value']['messages'][0];

        $from = $messageObj['from'] ?? '';
        $msgBody = $messageObj['text']['body'] ?? '';
        $msgId = $messageObj['id'] ?? '';

        logWebhook("Received message from $from: $msgBody (ID: $msgId)");

        // Here you can integrate AI response or other logic
        // Example: send back a static response
        $responseText = "Hello! We received your message: \"$msgBody\"";

        sendWhatsAppMessage($from, $responseText);
    }

    // Respond 200 OK to Meta
    http_response_code(200);
    echo json_encode(['status' => 'received']);
    exit;
}

// -----------------------------
// FUNCTION TO SEND MESSAGE BACK TO WHATSAPP
// -----------------------------
function sendWhatsAppMessage($to, $message) {
    $accessToken = 'EAAZAofzbUh2IBQo74gUzWimADHpQDAfTjOXj4ZAKn2oOfHfvCIJM39nhrIcZAPuFaZBFeKMfvWkKeFAxdnR7hiKIqwuPYFBXlk0TSSOqOcVJqZBlWYp8WOXyAnjT8bApqI0jeV6QUtHvk7hVWqkhQr78lQ6BbPjUVaZCrnTx7XGOot0GNgs6ofYXgccagBCfsmmz06RCitshuNaKDUZAMFHldJpCuWxXkWPqJXUcRdI26vF3HT7zTmXTYkUXLvcUovbEgW5HEto0zSPf3rOAtB0';  // YOUR_PERMANENT_ACCESS_TOKEN
    $phoneNumberId = '1055934350926832';      // YOUR_PHONE_NUMBER_ID

    $url = "https://graph.facebook.com/v19.0/$phoneNumberId/messages";

    $payload = [
        'messaging_product' => 'whatsapp',
        'to' => $to,
        'type' => 'text',
        'text' => ['body' => $message]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $accessToken",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $result = curl_exec($ch);
    if (curl_errno($ch)) {
        logWebhook("Error sending message: " . curl_error($ch));
    } else {
        logWebhook("Message sent successfully: $result");
    }
    curl_close($ch);
}
?>
