<?php
    // Send an email with extra headers.
    // Replace the example.com addresses with your own before testing.
    $to = "receiver@example.com";
    $subject = "Testing PHP Mail";
    $txt = "This mail is sent using the PHP mail function";

    // Headers are separated with \r\n
    $headers = "From: sender@example.com" . "\r\n" .
    "CC: copy@example.com";

    mail($to,$subject,$txt,$headers);

    // For an HTML email, add these two headers and write HTML in $txt:
    // $headers .= "\r\nMIME-Version: 1.0\r\nContent-Type: text/html; charset=UTF-8";
?>
