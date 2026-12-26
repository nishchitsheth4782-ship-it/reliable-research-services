<?php
/**
 * Reliable Research Services - PHP Mail Handler for Hostinger
 * Handles contact form submissions, sends notification to admin and confirmation to user.
 */

header('Content-Type: application/json; charset=UTF-8');

// Allow CORS if needed
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Get JSON or POST body
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$phone = trim($input['phone'] ?? '');
$company = trim($input['company'] ?? 'N/A');
$service = trim($input['service'] ?? 'General Inquiry');
$message = trim($input['message'] ?? '');

// Validation
if (empty($name) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please provide valid name, email, and message.']);
    exit();
}

$admin_email = 'nishchitsheth4782@gmail.com';
$website_url = 'https://reliable-research-services.in';

// 1. Send notification to Admin
$admin_subject = "New Inquiry: $service — $name";
$admin_body = "You have received a new inquiry from your website contact form:\n\n" .
              "Name: $name\n" .
              "Email: $email\n" .
              "Phone/WhatsApp: $phone\n" .
              "Company: $company\n" .
              "Service: $service\n\n" .
              "Message:\n$message\n";

$admin_headers = "From: no-reply@reliable-research-services.in\r\n" .
                 "Reply-To: $email\r\n" .
                 "X-Mailer: PHP/" . phpversion();

@mail($admin_email, $admin_subject, $admin_body, $admin_headers);

// 2. Send confirmation reply to the user using the exact requested template
$user_subject = "Thank you for contacting Reliable Research Services!";
$user_body = "Dear $name,\n\n" .
             "Thank you for reaching out to Reliable Research Services!\n\n" .
             "We have successfully received your inquiry regarding $service.\n\n" .
             "We appreciate your interest in working with us. Our team will review your requirements and get back to you shortly.\n\n" .
             "Your Inquiry Details:\n" .
             "- Name: $name\n" .
             "- Email: $email\n" .
             "- Service: $service\n" .
             "- Message: $message\n\n" .
             "Whether you are planning to publish your first book or looking to build a professional website, we are here to help turn your ideas into reality.\n\n" .
             "Thank you for considering Reliable Research Services.\n\n" .
             "Best Regards,\n\n" .
             "Team Reliable Research Services\n\n" .
             "Website: $website_url\n";

$user_headers = "From: contact@reliable-research-services.in\r\n" .
                "Reply-To: $admin_email\r\n" .
                "X-Mailer: PHP/" . phpversion();

@mail($email, $user_subject, $user_body, $user_headers);

echo json_encode([
    'success' => true,
    'message' => 'Inquiry submitted successfully!'
]);
exit();
?>
