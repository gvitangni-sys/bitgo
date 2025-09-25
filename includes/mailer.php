<?php
// includes/mailer.php

// Inclure l'autoloader de Composer
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendVerificationEmail($toEmail, $verificationToken) {
    $mail = new PHPMailer(true);
    
    try {
        // Configuration du serveur
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = SMTP_AUTH;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port = SMTP_PORT;
        
        // Destinataires
        $mail->setFrom(SMTP_USERNAME, SITE_NAME);
        $mail->addAddress($toEmail);
        
        // Contenu
        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Email - ' . SITE_NAME;
        
        $verificationLink = BASE_URL . 'verify_email.php?token=' . $verificationToken;
        
        $mail->Body = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='utf-8'>
                <title>Email Verification</title>
            </head>
            <body>
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                    <h2>Welcome to " . SITE_NAME . "!</h2>
                    <p>Thank you for registering. Please verify your email address by clicking the button below:</p>
                    <p style='text-align: center;'>
                        <a href='$verificationLink' style='background-color: #2e86de; color: white; 
                           padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block;'>
                            Verify Email Address
                        </a>
                    </p>
                    <p>Or copy and paste this link into your browser:<br>
                    <code>$verificationLink</code></p>
                    <p>This verification link will expire in 24 hours.</p>
                    <hr>
                    <p>If you didn't create an account with us, please ignore this email.</p>
                </div>
            </body>
            </html>
        ";
        
        $mail->AltBody = "Please verify your email by visiting this link: $verificationLink";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        echo '<div style="color:red; font-weight:bold;">Erreur PHPMailer : ' . htmlspecialchars($mail->ErrorInfo) . '</div>';
        return false;
    }
}

function sendWelcomeEmail($toEmail, $name) {
    $mail = new PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = SMTP_AUTH;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port = SMTP_PORT;
        
        $mail->setFrom(SMTP_USERNAME, SITE_NAME);
        $mail->addAddress($toEmail, $name);
        
        $mail->isHTML(true);
        $mail->Subject = 'Welcome to ' . SITE_NAME;
        
        $mail->Body = "
            <h2>Welcome to " . SITE_NAME . ", $name!</h2>
            <p>Your account has been successfully created and verified.</p>
            <p>You can now access all features of our platform.</p>
            <p>Thank you for choosing " . SITE_NAME . "!</p>
        ";
        
        $mail->AltBody = "Welcome to " . SITE_NAME . ", $name! Your account is now active.";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Welcome email error: " . $mail->ErrorInfo);
        return false;
    }
}
?>