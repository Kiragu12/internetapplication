<?php

//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Creating a class
class SendMail {
    public function Send_Mail($conf, $mailCnt) {
        //Create an instance; passing `true` enables exceptions
        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->SMTPDebug = SMTP::DEBUG_OFF;                      //Disable debug output
            $mail->isSMTP();                                          //Send using SMTP
            $mail->Host       = $conf['smtp_host'];                  //SMTP server
            $mail->SMTPAuth   = true;                                 //Enable SMTP authentication
            $mail->Username   = $conf['smtp_user'];                  //SMTP username (from conf)
            $mail->Password   = $conf['smtp_pass'];                  //SMTP password (App Password)
            $mail->SMTPSecure = ($conf['smtp_secure'] ?? 'ssl') === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS; //TLS/SSL
            $mail->Port       = $conf['smtp_port'];                  //SMTP port

            //Recipients - use values passed in $mailCnt
            $mail->setFrom($mailCnt['mail_from'], $mailCnt['name_from']);
            $mail->addAddress($mailCnt['mail_to'], $mailCnt['name_to']); //Add a recipient

            //Content
            $mail->isHTML(true);
            $mail->Subject = $mailCnt['subject'];
            $mail->Body    = $mailCnt['body'];

            $mail->send();
            echo 'Message has been sent';
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
}