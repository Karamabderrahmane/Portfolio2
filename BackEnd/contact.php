<?php
$formMessage = "";
$formMessageClass = "";
$name = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // SANITIZE INPUTS
    $name = trim($_POST["name"] ?? "");
    $email = filter_var($_POST["email"] ?? "", FILTER_VALIDATE_EMAIL);
    $message = trim($_POST["message"] ?? "");

    if (!$name || !$email || !$message) {
        $formMessage = "Please fill in all fields correctly.";
        $formMessageClass = "error";
        return;
    }

    // EMAIL SETTINGS
    $to = "karamziouchi@gmail.com";
    $subject = "Contact Form Submission from $name";

    $body = "
New Contact Form Submission
---------------------------

Name: $name
Email: $email
Time: " . date('Y-m-d H:i:s') . "

Message:
$message
";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // DEBUG MODE FOR XAMPP
    $debug = true;

    if ($debug) {
        file_put_contents("contact_log.txt", $body . "\n---------------------\n", FILE_APPEND);
        $formMessage = "Message logged successfully.";
        $formMessageClass = "success";
        return;
    }

    // PRODUCTION EMAIL
    if (mail($to, $subject, $body, $headers)) {
        $formMessage = "Your message has been sent successfully ✓";
        $formMessageClass = "success";
    } else {
        $formMessage = "Failed to send message. Please try again later.";
        $formMessageClass = "error";
    }
}
?>
