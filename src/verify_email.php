<?php
session_start();
include 'functions.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["email"])) {
        $email = trim($_POST["email"]);
        $code = generateVerificationCode();
        $_SESSION["verify_email"] = $email;
        $_SESSION["verify_code"] = $code;
        sendVerificationEmail($email, $code);
        $message = "✅ Verification code sent to $email. Check your inbox.";
    }

    if (isset($_POST["verification_code"])) {
        $input = trim($_POST["verification_code"]);
        if (isset($_SESSION["verify_code"]) && $input === $_SESSION["verify_code"]) {
            registerEmail($_SESSION["verify_email"]);
            $message = "🎉 Email {$_SESSION['verify_email']} verified successfully!";
            unset($_SESSION["verify_email"]);
            unset($_SESSION["verify_code"]);
        } else {
            $message = "❌ Invalid code.";
        }
    }
}

echo "<p style='text-align:center;margin-top:20px;'>$message</p>";
echo "<p style='text-align:center;'><a href='index.php'>← Back</a></p>";
?>
