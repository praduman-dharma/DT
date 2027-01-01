<?php
// Replace the example.com addresses with your own before testing.
$to_email = "receiver@example.com";
$subject = "Simple Email Test via PHP";
$body = "Hi,\n\nThis is a test email sent by a PHP script";
$headers = "From: sender@example.com";
// echo "hello";
if (mail($to_email, $subject, $body, $headers)) {
    // echo "hello";
    echo "Email successfully sent to $to_email...";
} else {
    echo "Email sending failed...";
}