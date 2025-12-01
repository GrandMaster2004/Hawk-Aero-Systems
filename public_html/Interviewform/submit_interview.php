<?php
require "config.php";
require "../vendor/autoload.php";   // PHPMailer path

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Admin Email
$adminEmail = "form@hawkaerosystem.co.uk";

// Get form values safely
$fullName       = $_POST['fullName'] ?? "";
$email          = $_POST['email'] ?? "";
$phone          = $_POST['phone'] ?? "";
$phoneCode      = $_POST['phoneCode'] ?? "";
$country        = $_POST['country'] ?? "";
$residency      = $_POST['residency'] ?? "";
$hasLicense     = $_POST['hasLicense'] ?? "";
$hasExperience  = $_POST['hasExperience'] ?? "";
$experienceInfo = $_POST['experienceInfo'] ?? "Not Provided";
$ownDrone       = $_POST['ownDrone'] ?? "";
$ownDroneInfo   = $_POST['ownDroneInfo'] ?? "Not Provided";
$willingTravel  = $_POST['willingTravel'] ?? "";
$visaInvestment = $_POST['visaInvestment'] ?? "";

/* ===========================================================
   CHECK DUPLICATE (Correct: match email OR (phoneCode + phone)
=========================================================== */

$check = $conn->prepare("
    SELECT id FROM drone_applications 
    WHERE email=? OR (phoneCode=? AND phone=?)
");
$check->bind_param("sss", $email, $phoneCode, $phone);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {

    // Mark last application as duplicate
    $conn->query("
        UPDATE drone_applications 
        SET isDuplicate = 1 
        WHERE email='$email' OR (phoneCode='$phoneCode' AND phone='$phone')
    ");

    // Notify admin
    $subject = "⚠ Duplicate Application Attempt - $fullName";
    $message = "
A user attempted to submit the form again.

Name: $fullName
Email: $email
Phone: $phoneCode $phone

Time: " . date("Y-m-d H:i:s");

    @mail($adminEmail, $subject, $message);

    echo "DUPLICATE";
    exit;
}

/* ===========================================================
   FILE UPLOAD HANDLER
=========================================================== */
function uploadFile($inputName, $folder) {
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
        return "";
    }

    $file = $_FILES[$inputName];
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

    $allowed = ["pdf", "jpg", "jpeg", "png", "webp"];
    if (!in_array($ext, $allowed)) return "";

    if (!is_dir($folder)) mkdir($folder, 0777, true);

    $newName = $folder . "/" . time() . "_" . rand(1000,9999) . "." . $ext;
    move_uploaded_file($file["tmp_name"], $newName);

    return $newName;
}

// Upload files
$cvFile       = uploadFile("cvFile", "uploads/cv");
$licenseFile  = uploadFile("licenseFile", "uploads/license");

/* ===========================================================
   INSERT ORIGINAL ENTRY (isDuplicate = 0)
=========================================================== */

$stmt = $conn->prepare("
INSERT INTO drone_applications
(fullName,email,phoneCode,phone,country,residency,hasLicense,hasExperience,
experienceInfo,ownDrone,ownDroneInfo,willingTravel,visaInvestment,cvFile,licenseFile,isDuplicate)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,0)
");

$stmt->bind_param(
    "sssssssssssssss",
    $fullName,$email,$phoneCode,$phone,$country,$residency,$hasLicense,
    $hasExperience,$experienceInfo,$ownDrone,$ownDroneInfo,$willingTravel,
    $visaInvestment,$cvFile,$licenseFile
);

$stmt->execute();

/* ===========================================================
   SEND APPLICATION EMAIL
=========================================================== */

$message = "
<h2>New Drone Pilot Application</h2>

<b>Full Name:</b> $fullName<br>
<b>Email:</b> $email<br>
<b>Phone:</b> $phoneCode $phone<br>
<b>Country:</b> $country<br><br>

<b>Residency:</b> $residency<br>
<b>Drone License:</b> $hasLicense<br>
<b>Experience:</b> $hasExperience<br>
<b>Experience Info:</b> $experienceInfo<br><br>

<b>Own Drone:</b> $ownDrone<br>
<b>Drone Info:</b> $ownDroneInfo<br><br>

<b>Willing to Travel:</b> $willingTravel<br>
<b>Visa Budget:</b> $visaInvestment<br><br>

<b>Submitted on:</b> " . date("Y-m-d H:i:s") . "<br>
";

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.hawkaerosystem.co.uk';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'form@hawkaerosystem.co.uk';
    $mail->Password   = 'aeronautics123@#';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->setFrom('form@hawkaerosystem.co.uk', 'Hawk Aero Careers');
    $mail->addAddress($adminEmail);

    if ($cvFile)      $mail->addAttachment($cvFile);
    if ($licenseFile) $mail->addAttachment($licenseFile);

    $mail->isHTML(true);
    $mail->Subject = "🎯 New Drone Pilot Application – $fullName";
    $mail->Body    = $message;

    $mail->send();

} catch (Exception $e) {
    echo "MAIL_ERROR";
    exit;
}

echo "OK";
?>
