<?php
/**
 * SAURABH PORTFOLIO - FULLY RESPONSIVE DARK THEME
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'PHPMailer/Exception.php';
require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';

// Database Connection
$servername = "sql105.infinityfree.com"; 
$username = "if0_41742987"; 
$password = "Saurabhpandey16"; 
$dbname = "if0_41742987_myportfolio";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name    = mysqli_real_escape_string($conn, $_POST['name'] ?? 'Not Provided');
    $email   = mysqli_real_escape_string($conn, $_POST['email'] ?? 'Not Provided');
    $phone   = mysqli_real_escape_string($conn, $_POST['phone'] ?? 'Not Provided');
    $message = mysqli_real_escape_string($conn, $_POST['message'] ?? 'No Message');

    $sql = "INSERT INTO contacts (name, phone, email, message) VALUES ('$name', '$phone', '$email', '$message')";

    if (mysqli_query($conn, $sql)) {
        
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'saurabhpandey9988portfolio@gmail.com'; 
            $mail->Password   = 'xlpvjpjztymyqvqx'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; 
            $mail->Port       = 465;

            $mail->setFrom('saurabhpandey9988portfolio@gmail.com', 'Saurabh Portfolio');
            $mail->addAddress('saurabhpandey9988portfolio@gmail.com'); 
            $mail->addReplyTo($email, $name);

            // --- RESPONSIVE HTML TEMPLATE START ---
            $email_template = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <style>
                    @media only screen and (max-width: 600px) {
                        .container { width: 100% !important; border-radius: 0 !important; }
                        .col { display: block !important; width: 100% !important; padding: 10px 0 !important; }
                    }
                </style>
            </head>
            <body style='margin: 0; padding: 0; background-color: #050505;'>
                <table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0' style='background-color: #050505;'>
                    <tr>
                        <td align='center' style='padding: 20px 10px;'>
                            <table class='container' role='presentation' width='600' cellspacing='0' cellpadding='0' border='0' style='background: #111111; border: 1px solid #3b82f6; border-radius: 20px; overflow: hidden;'>
                                
                                <tr>
                                    <td style='background: linear-gradient(90deg, #3b82f6, #8b5cf6); padding: 30px; text-align: center;'>
                                        <h1 style='margin: 0; font-family: Arial, sans-serif; color: #ffffff; font-size: 22px; text-transform: uppercase; letter-spacing: 2px;'>New Inquiry</h1>
                                    </td>
                                </tr>

                                <tr>
                                    <td style='padding: 30px;'>
                                        <table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0'>
                                            <tr>
                                                <td style='padding-bottom: 20px;'>
                                                    <p style='margin: 0; color: #8b5cf6; font-size: 12px; font-weight: bold; text-transform: uppercase; font-family: Arial;'>Full Name</p>
                                                    <p style='margin: 5px 0 0; color: #ffffff; font-size: 18px; font-family: Arial;'>$name</p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <table role='presentation' width='100%' cellspacing='0' cellpadding='0' border='0'>
                                                        <tr>
                                                            <td class='col' width='50%' valign='top' style='padding-bottom: 20px;'>
                                                                <p style='margin: 0; color: #8b5cf6; font-size: 12px; font-weight: bold; text-transform: uppercase; font-family: Arial;'>Email</p>
                                                                <p style='margin: 5px 0 0; color: #cccccc; font-size: 14px; font-family: Arial;'>$email</p>
                                                            </td>
                                                            <td class='col' width='50%' valign='top' style='padding-bottom: 20px;'>
                                                                <p style='margin: 0; color: #8b5cf6; font-size: 12px; font-weight: bold; text-transform: uppercase; font-family: Arial;'>Phone</p>
                                                                <p style='margin: 5px 0 0; color: #cccccc; font-size: 14px; font-family: Arial;'>$phone</p>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style='padding-top: 10px;'>
                                                    <div style='background: #1a1a1a; border-left: 4px solid #3b82f6; padding: 20px; border-radius: 8px;'>
                                                        <p style='margin: 0 0 10px 0; color: #3b82f6; font-size: 12px; font-weight: bold; text-transform: uppercase; font-family: Arial;'>Message</p>
                                                        <p style='margin: 0; color: #dddddd; line-height: 1.6; font-family: Arial;'>$message</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td style='padding: 20px; text-align: center; background: #0a0a0a; border-top: 1px solid #222;'>
                                        <p style='margin: 0; font-family: Arial; font-size: 10px; color: #555; letter-spacing: 2px;'>
                                            SENT FROM SAURABH PORTFOLIO ENGINE v2.0
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </body>
            </html>";
            // --- RESPONSIVE HTML TEMPLATE END ---

            $mail->isHTML(true);
            $mail->Subject = "Lead Alert: $name";
            $mail->Body    = $email_template;
            $mail->AltBody = "Name: $name | Email: $email | Phone: $phone | Message: $message";

            $mail->send();
            echo "SUCCESS";

        } catch (Exception $e) {
            echo "DATABASE_OK_BUT_MAIL_ERROR: " . $mail->ErrorInfo;
        }

    } else {
        echo "DB_ERROR: " . mysqli_error($conn);
    }
} else {
    echo "Direct access not allowed!";
}

mysqli_close($conn);
?>