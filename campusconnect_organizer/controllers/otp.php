<?php
require_once __DIR__ . "/../PHPMailer/Exception.php";
require_once __DIR__ . "/../PHPMailer/PHPMailer.php";
require_once __DIR__ . "/../PHPMailer/SMTP.php";

// Make a new 5 digit OTP and send it.
// $purpose is "register" or "forgot". Returns an error message, or "".
function sendOtp($email, $purpose) {
    global $mailUser, $mailPassword;

    $otp = (string) random_int(10000, 99999);

    // Save the OTP in the session. It is hashed and works for 10 minutes.
    $_SESSION["otp"] = password_hash($otp, PASSWORD_DEFAULT);
    $_SESSION["otpEmail"] = $email;
    $_SESSION["otpPurpose"] = $purpose;
    $_SESSION["otpExpires"] = time() + 10 * 60;
    $_SESSION["otpSentAt"] = time();
    $_SESSION["otpTries"] = 0;
    unset($_SESSION["demoOtp"]);

    // Forgot password: do not send anything if there is no such account
    if ($purpose == "forgot") {
        $person = findUserByEmail($email);

        if ($person == null || $person["status"] != "active") {
            return "";
        }
    }

    // No email settings: show the OTP on the page, only on localhost
    if ($mailUser == "") {
        if ($_SERVER["REMOTE_ADDR"] == "127.0.0.1" || $_SERVER["REMOTE_ADDR"] == "::1") {
            $_SESSION["demoOtp"] = $otp;
            return "";
        }

        return "Email is not set up. Please contact the administrator.";
    }

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = $mailUser;
        $mail->Password = $mailPassword;
        $mail->SMTPSecure = "ssl";
        $mail->Port = 465;
        $mail->setFrom($mailUser, "CampusConnect");
        $mail->addAddress($email);
        $mail->Subject = "CampusConnect OTP";
        $mail->Body = "Your OTP is " . $otp . ". It works for 10 minutes. Do not share it with anyone.";
        $mail->send();
    } catch (Exception $ex) {
        return "The OTP email could not be sent. Please try again.";
    }

    return "";
}

// Remove everything about the OTP after it is used
function clearOtp() {
    unset($_SESSION["otp"], $_SESSION["otpEmail"], $_SESSION["otpPurpose"], $_SESSION["otpExpires"]);
    unset($_SESSION["otpSentAt"], $_SESSION["otpTries"], $_SESSION["demoOtp"]);
}
?>
