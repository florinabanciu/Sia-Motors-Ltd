<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer.php';
require 'SMTP.php';
require 'Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["form_id"])) {

    $mail = new PHPMailer(true);

    try {
        // CONFIGURARE SMTP
        $mail->isSMTP();
        $mail->Host       = 'mail.privateemail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'office@siamotors.co.uk';
        $mail->Password   = 'Engine2020?'; // schimbă după test
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('office@siamotors.co.uk', 'Sia Motors');

        // EMAIL SEF
        $mail->addAddress('officesiamotors@yahoo.com', 'Manager');

        $mail->isHTML(true);

        /* =======================
           TYRE FORM
        ======================== */
        if ($_POST["form_id"] === "tyre_form") {

            $name      = htmlspecialchars($_POST["Name"] ?? '');
            $email     = htmlspecialchars($_POST["Email"] ?? '');
            $phone     = htmlspecialchars($_POST["Phone"] ?? '');
            $quantity  = htmlspecialchars($_POST["Quantity"] ?? '');
            $condition = htmlspecialchars($_POST["Condition"] ?? '');
            $tyreType  = htmlspecialchars($_POST["TyreType"] ?? '');

            $size  = '';
            $brand = '';

            if ($tyreType === "car") {
                $size  = htmlspecialchars($_POST["CarTyreSize"] ?? '');
                $brand = htmlspecialchars($_POST["CarTyreBrand"] ?? '');
            }

            if ($tyreType === "truck") {
                $size  = htmlspecialchars($_POST["TruckTyreSize"] ?? '');
                $brand = htmlspecialchars($_POST["TruckTyreBrand"] ?? '');
            }

            $mail->Subject = "New Tyre Enquiry - $name";

            $mail->Body = "
                <h2>New Tyre Enquiry</h2>
                <strong>Name:</strong> $name<br>
                <strong>Email:</strong> $email<br>
                <strong>Phone:</strong> $phone<br>
                <strong>Tyre Type:</strong> $tyreType<br>
                <strong>Tyre Size:</strong> $size<br>
                <strong>Brand:</strong> $brand<br>
                <strong>Quantity:</strong> $quantity<br>
                <strong>Condition:</strong> $condition
            ";
        }

        /* =======================
           CONTACT FORM
        ======================== */
        if ($_POST["form_id"] === "contact_form") {

            $name    = htmlspecialchars($_POST["name"] ?? '');
            $email   = htmlspecialchars($_POST["email"] ?? '');
            $phone   = htmlspecialchars($_POST["phone"] ?? '');
            $subject = htmlspecialchars($_POST["subject"] ?? '');
            $message = htmlspecialchars($_POST["message"] ?? '');
            $date    = htmlspecialchars($_POST["date"] ?? '');

            $mail->Subject = "New Contact Request - $name";

            $mail->Body = "
                <h2>New Contact Request</h2>
                <strong>Name:</strong> $name<br>
                <strong>Email:</strong> $email<br>
                <strong>Phone:</strong> $phone<br>
                <strong>Requested Service:</strong> $subject<br>
                <strong>Message:</strong> $message<br>
                <strong>Preferred Date:</strong> $date
            ";
        }

        // Reply-To dacă email valid
        if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mail->addReplyTo($email, $name);
        }

        $mail->send();

        // REDIRECT DUPĂ TRIMITERE
        header("Location: thank-you.html");
        exit;

    } catch (Exception $e) {
        echo "Email error: " . $mail->ErrorInfo;
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Tyre Enquiry Form</title>
<style>
body {
  font-family: "Iceberg", sans-serif;
  background: url('background.jpg') no-repeat center center fixed;
  background-size: cover;
  margin: 0;
  padding: 0;
}
.container {
  max-width: 600px;
  margin: 100px auto;
  padding: 30px;
  background: rgba(255,255,255,0.9);
  border-radius: 12px;
  box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}
h2 { color: #0B1E5B; margin-bottom: 25px; text-align:center;}
label { display: block; margin: 15px 0 5px; font-weight: 700; }
input, select { width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ccc; font-size: 14px; }
button {
  margin-top: 20px; padding: 12px; width: 100%;
  background: #0B1E5B; color: #FFC400; font-weight: 700;
  border: none; border-radius: 8px; cursor: pointer;
  transition: background 0.2s;
}
button:hover { background: #FFC400; color: #0B1E5B; }

/* Stilizare secțiune tip anvelope */
.tyre-type { margin: 20px 0; }
.tyre-type label { display: inline-block; margin-right: 20px; font-weight: normal; }
.car-tyres, .truck-tyres { margin-top: 15px; }
</style>
</head>
<body>
<div class="container">
  <h2>Tyre Enquiry Form</h2>
  <form method="post" action="contact.php">
    <label>Full Name</label>
    <input type="text" name="Name" required>

    <label>Email Address</label>
    <input type="email" name="Email" required>

    <label>Phone Number</label>
    <input type="tel" name="Phone" required>

    <!-- Tip anvelopă -->
    <div class="tyre-type">
      <p><strong>Select Tyre Type:</strong></p>
      <label>
        <input type="radio" name="TyreType" value="car" required>
        Car Tyres
      </label>
      <label>
        <input type="radio" name="TyreType" value="truck" required>
        Truck Tyres
      </label>
    </div>

    <!-- Anvelope pentru mașină -->
    <div class="car-tyres">
      <label>Tyre Size
        <select name="CarTyreSize">
          <option value="">Select Size</option>
          <option>185/65 R15</option>
          <option>195/55 R16</option>
          <option>205/55 R16</option>
          <option>215/60 R17</option>
          <option>225/45 R18</option>
        </select>
      </label>
      <label>Preferred Brand
        <select name="CarTyreBrand">
          <option value="">Select Brand</option>
          <option>Michelin</option>
          <option>Bridgestone</option>
          <option>Continental</option>
          <option>Goodyear</option>
          <option>Pirelli</option>
          <option>Dunlop</option>
          <option>Hankook</option>
        </select>
      </label>
    </div>

    <!-- Anvelope pentru tir -->
    <div class="truck-tyres">
      <label>Tyre Size
        <select name="TruckTyreSize">
          <option value="">Select Size</option>
          <option>295/80 R22.5</option>
          <option>315/70 R22.5</option>
          <option>385/65 R22.5</option>
          <option>425/65 R22.5</option>
        </select>
      </label>
      <label>Preferred Brand
        <select name="TruckTyreBrand">
          <option value="">Select Brand</option>
          <option>Michelin</option>
          <option>Bridgestone</option>
          <option>Continental</option>
          <option>Goodyear</option>
          <option>Pirelli</option>
          <option>Dunlop</option>
        </select>
      </label>
    </div>

    <label>Quantity</label>
    <select name="Quantity" required>
      <option value="">Select</option>
      <option>1</option>
      <option>2</option>
      <option>4</option>
    </select>

    <label>Tyre Condition</label>
    <select name="Condition" required>
      <option value="">Select</option>
      <option>New</option>
      <option>Part-Worn</option>
    </select>

    <button type="submit">Request a Quote</button>
  </form>
</div>
</body>
</html>