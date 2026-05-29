<?php
date_default_timezone_set('Asia/Kolkata');
require_once('PHPMailerAutoload.php');
$adminmail = "creatahmailinquiry@gmail.com";

function mailer($subject, $message, $receiver, $attachment = null) {
    // Basic validation to prevent "root@localhost" errors
    if (empty($receiver) || !filter_var($receiver, FILTER_VALIDATE_EMAIL)) {
        return false; 
    }

    $mail = new PHPMailer();
    $mail->IsSMTP();
    $mail->SMTPDebug = 0; 
    $mail->SMTPAuth = TRUE;
    $mail->SMTPSecure = "ssl";
    $mail->Port = 465;  
    $mail->Username = "enquiry@companyonline.in";
    $mail->Password = "ZMW.7oSxu3&9";
    $mail->Host = "companyonline.in";
    $mail->Mailer = "smtp";
    $mail->SetFrom("enquiry@companyonline.in", "Alagendran Nidhi");
    $mail->AddAddress($receiver);
    $mail->Subject = $subject;
    $mail->WordWrap = 80;
    $mail->MsgHTML($message); 
    $mail->IsHTML(true);

    // Add attachment if provided
    if ($attachment != null && file_exists($attachment)) {
        $mail->AddAttachment($attachment);
    }

    if(!$mail->send()) {
        return false;
    } else {
        return true; 
    }
}
?>