<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$conn = new mysqli("localhost", "root", "", "event_db");

if ($conn->connect_error) {
    die("<div class='error'>Database connection failed!</div>");
}

$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$event_name = $conn->real_escape_string($_POST['event_name']);

$sql = "INSERT INTO registrations (name, email, event_name) VALUES ('$name', '$email', '$event_name')";

if ($conn->query($sql) === TRUE) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'hossainsemon555@gmail.com';
        $mail->Password   = 'njbcucflunlcnoad';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('hossainsemon555@gmail.com', 'EventHub Portal');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'Registration Confirmed - ' . $event_name;
        $mail->Body    = "Hello <b>$name</b>,<br><br>Your registration for <b>$event_name</b> is confirmed!<br>See you at the event.";

        $mail->send();
        echo "<div class='success'>Registered successfully & confirmation email sent!</div>";
    } catch (Exception $e) {
        echo "<div class='success'>Registered, but email failed: {$mail->ErrorInfo}</div>";
    }
} else {
    echo "<div class='error'>Error saving data!</div>";
}

$conn->close();
?>