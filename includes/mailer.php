<?php
/**
 * PHPMailer Wrapper
 * Sends emails using SMTP settings from config/smtp.php
 */

require_once __DIR__ . '/../config/smtp.php';
require_once __DIR__ . '/../vendor/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../vendor/PHPMailer/src/SMTP.php';
require_once __DIR__ . '/../vendor/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * Send an email via SMTP
 *
 * @param string $to        Recipient email
 * @param string $subject   Email subject
 * @param string $body      HTML body
 * @param string $replyTo   Optional reply-to address
 * @param string $replyName Optional reply-to name
 * @return bool True on success
 */
function sendEmail($to, $subject, $body, $replyTo = '', $replyName = '') {
    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_ENCRYPTION === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;

        // Sender
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);

        // Reply-to
        if ($replyTo) {
            $mail->addReplyTo($replyTo, $replyName);
        } else {
            $mail->addReplyTo(SMTP_REPLY_TO, SMTP_FROM_NAME);
        }

        // Recipient
        $mail->addAddress($to);

        // Content
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $body));

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('PHPMailer Error: ' . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Send a contact form notification email
 */
function sendContactNotification($data) {
    $name    = htmlspecialchars($data['name'] ?? '', ENT_QUOTES, 'UTF-8');
    $email   = htmlspecialchars($data['email'] ?? '', ENT_QUOTES, 'UTF-8');
    $phone   = htmlspecialchars($data['phone'] ?? 'Not provided', ENT_QUOTES, 'UTF-8');
    $service = htmlspecialchars($data['service'] ?? 'Not specified', ENT_QUOTES, 'UTF-8');
    $details = nl2br(htmlspecialchars($data['details'] ?? '', ENT_QUOTES, 'UTF-8'));
    $date    = date('d M Y H:i');

    $body = "
    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
        <div style='background: linear-gradient(135deg, #0a0e1a, #0066ff); padding: 20px; border-radius: 12px 12px 0 0;'>
            <h1 style='color: #00d4ff; margin: 0; font-size: 20px;'>New Contact Form Submission</h1>
            <p style='color: #9ca3af; margin: 5px 0 0; font-size: 13px;'>{$date}</p>
        </div>
        <div style='background: #1a1d2e; padding: 20px; border-radius: 0 0 12px 12px; color: #e5e7eb;'>
            <table style='width: 100%; border-collapse: collapse;'>
                <tr><td style='padding: 8px 0; color: #9ca3af; width: 100px;'>Name:</td><td style='padding: 8px 0; font-weight: bold;'>{$name}</td></tr>
                <tr><td style='padding: 8px 0; color: #9ca3af;'>Email:</td><td style='padding: 8px 0;'><a href='mailto:{$email}' style='color: #00d4ff;'>{$email}</a></td></tr>
                <tr><td style='padding: 8px 0; color: #9ca3af;'>Phone:</td><td style='padding: 8px 0;'><a href='tel:{$phone}' style='color: #00d4ff;'>{$phone}</a></td></tr>
                <tr><td style='padding: 8px 0; color: #9ca3af;'>Service:</td><td style='padding: 8px 0;'>{$service}</td></tr>
            </table>
            <div style='margin-top: 16px; padding-top: 16px; border-top: 1px solid #374151;'>
                <p style='color: #9ca3af; margin: 0 0 8px; font-size: 13px;'>Message:</p>
                <p style='margin: 0; line-height: 1.6;'>{$details}</p>
            </div>
        </div>
    </div>";

    return sendEmail(
        NOTIFY_EMAIL,
        "New Enquiry from {$name} — Gary's Tech Hub",
        $body,
        $email,
        $name
    );
}
