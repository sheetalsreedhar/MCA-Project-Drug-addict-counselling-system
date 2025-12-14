<?php
use PHPMailer\PHPMailer\PHPMailer;

require_once 'phpmailer/Exception.php';
require_once 'phpmailer/PHPMailer.php';
require_once 'phpmailer/SMTP.php';

$mail = new PHPMailer(true);

$alert = '';

if(isset($_POST['submit'])){
  $From = $_POST['From'];
  $Email = $_POST['Email'];
  $Message = $_POST['Message'];

  try{
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'sheebabuloo1@gmail.com'; // Gmail address which you want to use as SMTP server
    $mail->Password = 'sheetalsreedhar24'; // Gmail address Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = '587';

    $mail->setFrom('sheebabuloo1@gmail.com'); // Gmail address which you used as SMTP server
    $mail->addAddress($Email); // Email address where you want to receive emails (you can use any of your gmail address including the gmail address which you used as SMTP server)

    $mail->isHTML(true);
    $mail->Subject = 'DrugAddictCounselling';
    $mail->Body = "<h3>From : $From <br>Message : $Message</h3>";

    $mail->send();
    $alert = '<div class="alert-success">
                 <span>Message Sent!!!</span>
                </div>';
  } catch (Exception $e){
    $alert = '<div class="alert-error">
                <span>'.$e->getMessage().'</span>
              </div>';
  }
}
?>
