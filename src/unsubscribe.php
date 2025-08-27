<?php
session_start();
include 'functions.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["unsubscribe_email"])) {
        $email = trim($_POST["unsubscribe_email"]);
        $code = generateVerificationCode();

        file_put_contents(__DIR__ . '/pending_verifications.txt', "$email:$code\n", FILE_APPEND);
        sendUnsubscribeVerificationEmail($email, $code);

        $message = "📩 A verification code has been sent to <strong>$email</strong>.";
    }

    if (isset($_POST["verification_code"])) {
        $code = trim($_POST["verification_code"]);
        $pending = file(__DIR__ . '/pending_verifications.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $found = false;

        foreach ($pending as $index => $line) {
            list($stored_email, $stored_code) = explode(":", $line);
            if (trim($stored_code) === $code) {
                unsubscribeEmail($stored_email);
                unset($pending[$index]);
                file_put_contents(__DIR__ . '/pending_verifications.txt', implode("\n", $pending));
                $message = "✅ <strong>$stored_email</strong> has been unsubscribed successfully.";
                $found = true;
                break;
            }
        }

        if (!$found) {
            $message = "❌ Invalid verification code.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Unsubscribe - XKCD</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fce4ec, #f3e5f5, #ede7f6);
            background-size: 300% 300%;
            animation: gradientBG 10s ease infinite;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        h2 {
            color: #7b1fa2;
            margin-bottom: 25px;
            font-size: 26px;
            text-align: center;
        }

        .box {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
            width: 330px;
            text-align: center;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .box:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #6a1b9a;
            text-align: left;
        }

        input[type="email"],
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 2px solid #ce93d8;
            border-radius: 10px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        input:focus {
            border-color: #ab47bc;
            outline: none;
        }

        button {
            background-color: #ba68c8;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #9c27b0;
        }

        .msg {
            margin-top: 20px;
            padding: 15px;
            background: #f3e5f5;
            color: #4a148c;
            border-left: 5px solid #ab47bc;
            border-radius: 10px;
            max-width: 330px;
            text-align: center;
        }

        .back-link {
            margin-top: 15px;
            text-align: center;
        }

        .back-link a {
            color: #6a1b9a;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <h2>🔕 Unsubscribe from XKCD Comics</h2>

    <!-- Step 1: Email Input -->
    <div class="box">
        <form method="POST">
            <label for="unsubscribe_email">Enter Your Email:</label>
            <input type="email" name="unsubscribe_email" required>
            <button id="submit-unsubscribe" type="submit">Unsubscribe</button>
        </form>
    </div>

    <!-- Step 2: Verification Code -->
    <div class="box">
        <form method="POST">
            <label for="verification_code">Enter Verification Code:</label>
            <input type="text" name="verification_code" maxlength="6" required>
            <button id="submit-verification" type="submit">Verify</button>
        </form>
    </div>

    <!-- Message Display -->
    <?php if ($message): ?>
        <div class="msg"><?= $message ?></div>
    <?php endif; ?>

    <!-- Back to Subscribe -->
    <div class="back-link">
        <p>🎯 Want to subscribe again? <a href="index.php">Back to Subscribe</a></p>
    </div>

</body>
</html>
