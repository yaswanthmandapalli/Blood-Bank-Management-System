<?php
// Include PHPMailer files
require './PHPMailer-master/src/PHPMailer.php';
require './PHPMailer-master/src/SMTP.php';
require './PHPMailer-master/src/Exception.php';

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Send Email via PHPMailer</title>
    <style>{
        text-align:center;
    }</style>
</head>
<body>
    <h2>Send Email Using PHPMailer</h2>
    <form method="post">
        <label for"em">Recipient Email:</label>
        <input type="email" name="to" required><br><br>

        <label for"s">Subject:</label>
        <input type="text" name="subject" required><br><br>

        <label for"m">Message:</label><br>
        <textarea name="message" rows="5" cols="40" required></textarea><br><br>

        <input type="submit" name="send" value="Send Email">
    </form>

<?php
if (isset($_POST['send'])) {
    $to = $_POST['to'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'gcoloab@gmail.com'; // your Gmail
        $mail->Password   = 'dnimfjezbecxcjjk';    // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('your_email@gmail.com', 'Yaswanth');
        $mail->addAddress($to);

        // Email content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = nl2br($message);
        $mail->AltBody = strip_tags($message);

        $mail->send();
        echo "<p style='color:green;'>✅ Email sent successfully to $to</p>";
    } catch (Exception $e) {
        echo "<p style='color:red;'>❌ Email could not be sent. Error: {$mail->ErrorInfo}</p>";
    }
}
?>
</body>
</html>