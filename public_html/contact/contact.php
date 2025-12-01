<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../db_config.php';   // Database connection file
require '../vendor/autoload.php'; // PHPMailer autoload

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // === SANITIZE INPUTS ===
    $name = htmlspecialchars(trim($_POST['name']));
    $company = htmlspecialchars(trim($_POST['companyName'] ?? ''));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
    $country = htmlspecialchars(trim($_POST['country']));
    $city = htmlspecialchars(trim($_POST['city']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Combine country code + phone
    $countryCode = $_POST['countryCode'] ?? '';
    $phoneNumber = $_POST['phone'] ?? '';
    $phone = trim($countryCode . ' ' . $phoneNumber);

    // === BASIC VALIDATION ===
    if (empty($name) || empty($email) || empty($message)) {
        echo "❌ Please fill in all required fields.";
        exit;
    }

    // === STORE IN DATABASE ===
    $stmt = $conn->prepare("INSERT INTO contact_messages 
        (name, companyName, email, phone, subject, country, city, message)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $company, $email, $phone, $subject, $country, $city, $message);

    if ($stmt->execute()) {

        // === SEND EMAIL USING PHPMailer ===
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.hawkaerosystem.co.uk';  // SMTP server
            $mail->SMTPAuth = true;
            $mail->Username = 'form@hawkaerosystem.co.uk';  
            $mail->Password = 'aeronautics123@#';  // ⚠️ Ideally move this to a secure config file
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;  
            $mail->Port = 465;

            // === EMAIL HEADERS ===
            $mail->setFrom('form@hawkaerosystem.co.uk', 'Agri-Hawk Contact');
            $mail->addAddress('form@hawkaerosystem.co.uk', 'Agri-Hawk Admin');
            $mail->addReplyTo($email, $name);

            // === EMAIL CONTENT ===
            $mail->isHTML(true);
            $mail->Subject = "New Inquiry from $name";
            $mail->Body = "
                <h2 style='color:#0077ff;'>New Contact Form Submission</h2>
                <p><strong>Name:</strong> $name</p>
                <p><strong>Company:</strong> $company</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Phone:</strong> $phone</p>
                <p><strong>Using Drone:</strong> $subject</p>
                <p><strong>Country:</strong> $country</p>
                <p><strong>City:</strong> $city</p>
                <p><strong>Message:</strong><br>$message</p>
                <hr>
                <p style='font-size:12px;color:#999;'>This message was sent automatically from the Agri-Hawk website.</p>
            ";

            $mail->send();
            echo "✅ Your message has been sent successfully!";
        } catch (Exception $e) {
            echo "⚠️ Message saved, but email failed: {$mail->ErrorInfo}";
        }

    } else {
        echo "❌ Error saving data to the database.";
    }

    $stmt->close();
    $conn->close();
}
?>
