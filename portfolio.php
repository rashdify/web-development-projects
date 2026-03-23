<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect data from the form
    $name = htmlspecialchars($_POST['username']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars($_POST['msg']);

    // Your details
    $to = "your-email@example.com"; // <--- CHANGE THIS TO YOUR EMAIL
    $subject = "New Portfolio Message from " . $name;
    
    $body = "Name: $name\n";
    $body .= "Email: $email\n\n";
    $body .= "Message:\n$message";
    
    $headers = "From: " . $email;

    // Send the email
    if (mail($to, $subject, $body, $headers)) {
        echo "<script>alert('Message Sent Successfully!'); window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Oops! Something went wrong. Please try again.'); window.history.back();</script>";
    }
}
?>