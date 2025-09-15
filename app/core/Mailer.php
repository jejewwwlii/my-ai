<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

class Mailer {

    private $address = [];
    private $reply = [];
    private $cc = [];
    private $bcc = [];
    private $attachment = [];
    private $Subject;
    private $Body;
    private $AltBody;
    
    public function addAddress(string $email, string $name = ''){
        $this->address[] = ['email' => $email, 'name' => $name];
    }

    public function addReply(string $email, string $name = ''){
        $this->reply[] = ['email' => $email, 'name' => $name];
    }

    public function addCC(string $email){
        $this->cc[] = $email;
    }

    public function addBCC(string $email){
        $this->bcc[] = $email;
    }

    public function addAttachment(string $path, string $optional_name = ''){
        $this->attachment[] = ['path' => $path, 'name' => $optional_name];
    }

    public function Subject(string $text = ''){
        $this->Subject = $text;
    }

    public function Body(string $text = ''){
        $this->Body = $text;
    }

    public function AltBody(string $text = ''){
        $this->AltBody = $text;
    }

    public function SendMailer(){
        $mail = new PHPMailer(true);

        try {
            //Server settings
            // $mail->SMTPDebug = SMTP::DEBUG_CONNECTION;                      // Enable verbose debug output
            $mail->isSMTP();                                            // Send using SMTP
            $mail->Host       = 'smtp.gmail.com';                       // Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
            $mail->Username   = MAILER_USERNAME;                 // SMTP username
            $mail->Password   = MAILER_PASSWORD;                        // SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged || PHPMailer::ENCRYPTION_STARTTLS
            $mail->Port       = 465;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above || 587
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true
                )
            );

            //Recipients
            $mail->setFrom(MAILER_USERNAME, 'No Reply');
            foreach ($this->address as $key => $value) {
                if ($value['name'] == '') {
                    $mail->addAddress($value['email']);
                }else{
                    $mail->addAddress($value['email'], $value['name']);
                }
            }
            foreach ($this->reply as $key => $value) {
                if ($value['name'] == '') {
                    $mail->addReplyTo($value['email']);
                }else{
                    $mail->addReplyTo($value['email'], $value['name']);
                }
            }
            foreach ($this->cc as $key => $value) {
                $mail->addCC($value);
            }
            foreach ($this->bcc as $key => $value) {
                $mail->addBCC($value);
            }

            // Attachments
            // $mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
            // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name

            foreach ($this->attachment as $key => $value) {
                if ($value['name'] == '') {
                    $mail->addAttachment($value['path']);
                }else{
                    $mail->addAttachment($value['path'], $value['name']);
                }
            }

            // Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject = $this->Subject;
            $mail->Body    = $this->Body;
            $mail->AltBody = $this->AltBody;

            $mail->send();

            $return = ['success' => true];
            return $return;
        } catch (Exception $th) {
            $return = ['success' => true, 'error' => $th->getMessage()];
            return $return;
        }
    }
    
}