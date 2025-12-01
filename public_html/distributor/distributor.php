<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../db_config.php';       // connect to your MySQL (ServerByt)
require '../vendor/autoload.php'; // load PHPMailer

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // === SANITIZE INPUT DATA ===
    function clean($data) {
        return htmlspecialchars(trim($data));
    }

    $country       = clean($_POST['country'] ?? '');
    $city          = clean($_POST['city'] ?? '');
    $models        = isset($_POST['models']) ? (is_array($_POST['models']) ? implode(", ", $_POST['models']) : clean($_POST['models'])) : '';
    $companyName   = clean($_POST['companyName'] ?? '');
    $website       = clean($_POST['website'] ?? '');
    $businessType  = clean($_POST['businessType'] ?? '');
    $turnover      = clean($_POST['turnover'] ?? '');
    $name          = clean($_POST['name'] ?? '');
    $jobTitle      = clean($_POST['jobTitle'] ?? '');
    $email         = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $brands        = clean($_POST['brands'] ?? '');
    $message       = clean($_POST['message'] ?? '');

    // Combine country code + phone
    $countryCode   = clean($_POST['countryCode'] ?? '');
    $phoneNumber   = clean($_POST['phone'] ?? '');
    $phone         = trim($countryCode . ' ' . $phoneNumber);

    // === HANDLE FILE UPLOAD ===
    $filePath = "";
    if (!empty($_FILES['file']['name']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "../uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES['file']['name']);
        $filePath = $uploadDir . $fileName;

        if (!move_uploaded_file($_FILES['file']['tmp_name'], $filePath)) {
            $filePath = "";
        }
    }

    // === VALIDATE REQUIRED FIELDS ===
    if (empty($name) || empty($email) || empty($companyName) || empty($country) || empty($city)) {
        echo "❌ Please fill in all required fields.";
        exit;
    }

    // === SAVE TO DATABASE ===
    $stmt = $conn->prepare("
        INSERT INTO distributor_applications 
        (country, city, models, companyName, website, businessType, turnover, name, jobTitle, email, phone, brands, message, filePath)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "ssssssssssssss",
        $country, $city, $models, $companyName, $website, $businessType, $turnover,
        $name, $jobTitle, $email, $phone, $brands, $message, $filePath
    );

    if ($stmt->execute()) {

        // === SEND EMAIL ===
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.hawkaerosystem.co.uk';
            $mail->SMTPAuth = true;
            $mail->Username = 'form@hawkaerosystem.co.uk';
            $mail->Password = 'aeronautics123@#'; // ⚠️ move to env/config in production
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;

            $mail->setFrom('form@hawkaerosystem.co.uk', 'Agri-Hawk Distributor');
            $mail->addAddress('form@hawkaerosystem.co.uk', 'Agri-Hawk Admin');
            $mail->addReplyTo($email, $name);

            // Attach file if uploaded
            if (!empty($filePath) && file_exists($filePath)) {
                $mail->addAttachment($filePath);
            }

            // === EMAIL BODY ===
            $mail->isHTML(true);
            $mail->Subject = "New Distributor Application from $name";
            $mail->Body = "
                <h2 style='color:#0077ff;'>New Distributor / Dealer Application</h2>
                <p><strong>Name:</strong> $name</p>
                <p><strong>Job Title:</strong> $jobTitle</p>
                <p><strong>Company:</strong> $companyName</p>
                <p><strong>Website:</strong> $website</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Phone:</strong> $phone</p>
                <p><strong>Country:</strong> $country</p>
                <p><strong>City:</strong> $city</p>
                <p><strong>Business Type:</strong> $businessType</p>
                <p><strong>Annual Turnover:</strong> $turnover</p>
                <p><strong>Drone Models Interested:</strong> $models</p>
                <p><strong>Other Brands Represented:</strong> $brands</p>
                <p><strong>Message:</strong><br>$message</p>
                <p><strong>Uploaded File:</strong> " . (!empty($filePath) ? basename($filePath) : "None") . "</p>
                <hr>
                <p style='font-size:12px;color:#999;'>Submitted via the Agri-Hawk Distributor Application form.</p>
            ";

            $mail->send();
            echo "✅ Application submitted successfully!";
        } catch (Exception $e) {
            echo "⚠️ Application saved, but email failed: {$mail->ErrorInfo}";
        }
    } else {
        echo "❌ Error saving to the database.";
    }

    $stmt->close();
    $conn->close();
}
?>
