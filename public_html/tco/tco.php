<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../db_config.php';      // Your ServerByt MySQL config
require '../vendor/autoload.php'; // PHPMailer

header("Access-Control-Allow-Origin: https://hawkaerosystem.co.uk");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Read and sanitize JSON payload
$data = json_decode(file_get_contents("php://input"), true);

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($data)) {
    $name        = $data['name'] ?? '';
    $contact     = $data['contact'] ?? '';
    $email       = $data['email'] ?? '';
    $currency    = $data['currency'] ?? '';
    $drone       = $data['drone'] ?? '';
    $competitor  = $data['competitor'] ?? '';
    $farmSize    = $data['farmSize'] ?? '';
    $ownership   = $data['ownership'] ?? '';
    $interest    = $data['interestRate'] ?? '';
    $loanTenure  = $data['loanTenure'] ?? '';
    $electricity = $data['electricity'] ?? '';
    $fuel        = $data['fuel'] ?? '';
    $extraProfit = $data['summary']['extraProfit'] ?? '';
    $projAgri    = $data['summary']['projAgri'] ?? '';
    $projTrad    = $data['summary']['projTrad'] ?? '';

    // Save to MySQL
    $stmt = $conn->prepare("INSERT INTO tco_reports 
        (name, contact, email, currency, drone, competitor, farmSize, ownership, interestRate, loanTenure, electricity, fuel, extraProfit, projAgri, projTrad)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssssssss", 
        $name, $contact, $email, $currency, $drone, $competitor, $farmSize, 
        $ownership, $interest, $loanTenure, $electricity, $fuel, $extraProfit, $projAgri, $projTrad
    );

    if ($stmt->execute()) {
        // Send Email Notification
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.hawkaerosystem.co.uk';
            $mail->SMTPAuth = true;
            $mail->Username = 'form@hawkaerosystem.co.uk';
            $mail->Password = 'aeronautics123@#';  // replace with real one
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;

            $mail->setFrom('form@hawkaerosystem.co.uk', 'Agri-Hawk Reports');
            $mail->addAddress('form@hawkaerosystem.co.uk');
            $mail->addReplyTo($email, $name);
            $mail->isHTML(true);
            $mail->Subject = "New TCO Report Request from $name";
            $mail->Body = "
                <h3>TCO Report Request</h3>
                <p><strong>Name:</strong> $name</p>
                <p><strong>Contact:</strong> $contact</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Drone:</strong> $drone</p>
                <p><strong>Competitor:</strong> $competitor</p>
                <p><strong>Farm Size:</strong> $farmSize acres</p>
                <p><strong>Currency:</strong> $currency</p>
                <p><strong>Ownership Period:</strong> $ownership years</p>
                <p><strong>Interest Rate:</strong> $interest%</p>
                <p><strong>Loan Tenure:</strong> $loanTenure months</p>
                <p><strong>Electricity:</strong> $electricity</p>
                <p><strong>Fuel:</strong> $fuel</p>
                <hr>
                <p><strong>Extra Profit:</strong> $extraProfit</p>
                <p><strong>Projected Agri Profit:</strong> $projAgri</p>
                <p><strong>Projected Traditional Profit:</strong> $projTrad</p>
            ";
            $mail->send();
            echo "✅ Report submitted successfully!";
        } catch (Exception $e) {
            echo "⚠️ Saved, but email failed: {$mail->ErrorInfo}";
        }
    } else {
        echo "❌ Failed to save to database.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "❌ Invalid request.";
}
?>
