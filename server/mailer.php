<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/src/Exception.php';
require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';

function sendRegistrationEmail_jobseeker($toEmail, $toName) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();                                            
        $mail->Host       = 'smtp.gmail.com';                     
        $mail->SMTPAuth   = true;                                 
        $mail->Username   = 'knvirani330@gmail.com';            
        $mail->Password   = 'ufquaavondiesokg'; // Gmail App Password
        $mail->SMTPSecure = 'ssl';         
        $mail->Port       = 465;                                  

        // Recipients
        $mail->setFrom('knvirani330@gmail.com', 'JobSeek');
        $mail->addAddress($toEmail, $toName);     

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Welcome to JobSeek!";
        $mail->Body = str_replace(
            '{{USERNAME}}', 
            htmlspecialchars($toName), 
            file_get_contents('../email_templates/register_mail_jobseeker.html')
        );

        $mail->send();
        // Optional: Log success
    } catch (Exception $e) {
        error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
    }
}

function sendRegistrationEmail_company($toEmail, $toName) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();                                            
        $mail->Host       = 'smtp.gmail.com';                     
        $mail->SMTPAuth   = true;                                 
        $mail->Username   = 'knvirani330@gmail.com';            
        $mail->Password   = 'ufquaavondiesokg'; // Gmail App Password
        $mail->SMTPSecure = 'ssl';         
        $mail->Port       = 465;                                  

        // Recipients
        $mail->setFrom('knvirani330@gmail.com', 'JobSeek');
        $mail->addAddress($toEmail, $toName);     

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Welcome to JobSeek!";
        $mail->Body = str_replace(
            '{{USERNAME}}', 
            htmlspecialchars($toName), 
            file_get_contents('../email_templates/register_mail_company.html')
        );

        $mail->send();
        // Optional: Log success
    } catch (Exception $e) {
        error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
    }
}


function sendOtpEmail($toEmail, $otp) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();                                            
        $mail->Host       = 'smtp.gmail.com';                     
        $mail->SMTPAuth   = true;                                 
        $mail->Username   = 'knvirani330@gmail.com';            
        $mail->Password   = ''; // Gmail App Password
        $mail->SMTPSecure = 'ssl';         
        $mail->Port       = 465;                                  

        // Recipients
        $mail->setFrom('knvirani330@gmail.com', 'JobSeek');
        $mail->addAddress($toEmail);     

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Welcome to JobSeek!";
        $mail->Body = '
            <html>
            <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { padding: 20px; border: 1px solid #ccc; background-color: #f9f9f9; }
                h2 { color: #007BFF; }
            </style>
            </head>
            <body>
            <div class="container">
                <h2>JobSeek</h2>
                <p> Registration OTP is generated successfully. </p>
                <p> Your OTP is ' . nl2br(htmlspecialchars($otp)) . '</p>
                <p> Do not share your OTP to anyone.  </p>
                <a href="" target="_blank"><img src="https://i.postimg.cc/SNwyQ72j/logo.png" border="0" alt="JobSeek Logo"/></a>
            
            </div>
            </body>
            </html>';

        $mail->send();
        // Optional: Log success
    } catch (Exception $e) {
        error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
    }
}
