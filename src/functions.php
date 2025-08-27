<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';
require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/credentials.php'; // Load credentials

function generateVerificationCode() {
    return str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

function sendVerificationEmail($email, $code) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USER;
        $mail->Password   = MAIL_PASS;
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom(MAIL_USER, 'XKCD Bot');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Your Verification Code';
        $mail->Body    = "<p>Your verification code is: <strong>$code</strong></p>";

        $mail->send();
    } catch (Exception $e) {
        file_put_contents(__DIR__ . '/mail_log.txt', "❌ Mail to $email failed: {$mail->ErrorInfo}\n", FILE_APPEND);
    }
}

function sendUnsubscribeVerificationEmail($email, $code) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USER;
        $mail->Password   = MAIL_PASS;
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom(MAIL_USER, 'XKCD Bot');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Confirm Un-subscription';
        $mail->Body    = "<p>To confirm un-subscription, use this code: <strong>$code</strong></p>";

        $mail->send();
    } catch (Exception $e) {
        file_put_contents(__DIR__ . '/mail_log.txt', "❌ Unsubscribe Mail to $email failed: {$mail->ErrorInfo}\n", FILE_APPEND);
    }
}

function registerEmail($email) {
    $file = __DIR__ . '/registered_emails.txt';
    $emails = file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES) : [];
    if (!in_array($email, $emails)) {
        file_put_contents($file, $email . "\n", FILE_APPEND);
    }
}

function unsubscribeEmail($email) {
    $file = __DIR__ . '/registered_emails.txt';
    if (!file_exists($file)) return;
    $emails = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $emails = array_filter($emails, fn($e) => trim($e) !== trim($email));
    file_put_contents($file, implode(PHP_EOL, $emails) . PHP_EOL);
}

function fetchAndFormatXKCDData() {
    $randomId = rand(1, 2800);
    $json = @file_get_contents("https://xkcd.com/$randomId/info.0.json");
    if ($json === FALSE) return false;

    $data = json_decode($json, true);
    if (!$data || !isset($data['img'])) return false;

    $html = "<h2>XKCD Comic</h2>";
    $html .= "<img src=\"{$data['img']}\" alt=\"XKCD Comic\">";
    $html .= "<p><a href='http://xkcd.byethost11.com/unsubscribe.php'>Unsubscribe</a></p>";

    return $html;
}

function sendComicEmail($email, $htmlContent) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USER;
        $mail->Password   = MAIL_PASS;
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom(MAIL_USER, 'XKCD Bot');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Your XKCD Comic';
        $mail->Body    = $htmlContent;

        $mail->send();
    } catch (Exception $e) {
        file_put_contents(__DIR__ . '/mail_log.txt', "❌ Comic Mail to $email failed: {$mail->ErrorInfo}\n", FILE_APPEND);
    }
}

function sendXKCDUpdatesToSubscribers() {
    $file = __DIR__ . '/registered_emails.txt';
    if (!file_exists($file)) {
        file_put_contents('cron_log.txt', "❌ registered_emails.txt not found\n", FILE_APPEND);
        return;
    }

    $subscribers = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $htmlContent = fetchAndFormatXKCDData();
    if (!$htmlContent) {
        file_put_contents('cron_log.txt', "❌ Failed to fetch XKCD data\n", FILE_APPEND);
        return;
    }

    foreach ($subscribers as $email) {
        sendComicEmail($email, $htmlContent);
        file_put_contents('cron_log.txt', "✅ Comic sent to $email\n", FILE_APPEND);
    }
}
