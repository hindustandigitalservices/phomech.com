<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include PHPMailer files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/POP3.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/SMTP.php';

// Check if form is submitted
if (isset($_POST['Submit'])) {


// Form Data
$name = $_POST['name'];
$company = $_POST['company'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$product = $_POST['product'];
$city = $_POST['city'];
$message = $_POST['message'];

// Resume Upload
$resumePath = '';

if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {

    $allowed = ['pdf', 'doc', 'docx', 'txt', 'rtf'];
    $fileName = $_FILES['resume']['name'];
    $fileTmp = $_FILES['resume']['tmp_name'];
    $fileSize = $_FILES['resume']['size'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($fileExt, $allowed)) {
        die("Only PDF, DOC, DOCX, TXT and RTF files are allowed.");
    }

    if ($fileSize > 5 * 1024 * 1024) {
        die("File size should be less than 5MB.");
    }

    $uploadDir = "uploads/";

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $newFileName = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $fileName);
    $resumePath = $uploadDir . $newFileName;

    move_uploaded_file($fileTmp, $resumePath);
}

// Create Mail Object
$mail = new PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'rohanshinde4242@gmail.com';
    $mail->Password = 'lysk lszj uqsv yzip';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('info@phomech.com', 'Website Career Form');
    $mail->addReplyTo($email, $name);
    $mail->addAddress('sales@phomech.com');

    // Attach Resume
    if (!empty($resumePath) && file_exists($resumePath)) {
        $mail->addAttachment($resumePath);
    }

    $mail->isHTML(true);
    $mail->Subject = "New Career Application - $name";

    $mail->Body = "
    <h3>New Career Application</h3>

    <p><strong>Name:</strong> {$name}</p>
    <p><strong>Education / Degree:</strong> {$company}</p>
    <p><strong>Email:</strong> {$email}</p>
    <p><strong>Phone:</strong> {$phone}</p>
    <p><strong>Application For:</strong> {$product}</p>
    <p><strong>City:</strong> {$city}</p>
    <p><strong>Message:</strong><br>{$message}</p>
    ";

    if ($mail->send()) {

        echo "<script>
                alert('Application submitted successfully!');
                window.location.href='index.php';
              </script>";
        exit();

    } else {

        echo "<script>
                alert('Unable to send application.');
                window.history.back();
              </script>";
    }

} catch (Exception $e) {

    echo "Mailer Error: " . $mail->ErrorInfo;
}


}

?>