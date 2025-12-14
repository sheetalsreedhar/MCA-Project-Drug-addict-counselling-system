<?php
require './PHPMailer-5.2-stable/PHPMailerAutoload.php';
require '../dbconfig.php';
  $PatientName = $_REQUEST["PatientName"];
  $email = $_REQUEST["email"];
  $Appointment_Id=$_REQUEST["Appointment_Id"];
  $counseller_name=$_REQUEST["counseller_name"];
  $date=$_REQUEST["date"];
  $time_slat=$_REQUEST["chkbox"];
  
  $sql="SELECT `time_slat` FROM `timeslat_tb` WHERE `timeslat_id`='$time_slat'";
  $exec=mysqli_query($connection,$sql);
  if(mysqli_num_rows($exec)>0){
	  $result=mysqli_fetch_array($exec);
	  $time_slat=$result['time_slat'];
  }
  $sql="SELECT `counseller_name` FROM `counseller_tb` WHERE `counseller_id`='$counseller_name'";
  $exec=mysqli_query($connection,$sql);
  if(mysqli_num_rows($exec)>0){
	  $result=mysqli_fetch_array($exec);
	  $counseller_name=$result['counseller_name'];
  }

$mail = new PHPMailer;

$mail->SMTPDebug = 4;                               // Enable verbose debug output

$mail->isSMTP();                                      // Set mailer to use SMTP
$mail->Host = 'smtp.gmail.com';  // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                               // Enable SMTP authentication
$mail->Username = 'sheetalsreedhar24@gmail.com';                 // SMTP username
$mail->Password = 'sheebabuloo24';                           // SMTP password
$mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
$mail->Port = 587;                                    // TCP port to connect to

$mail->setFrom('sheetalsreedhar24@gmail.com', 'Drug Addict Counselling System');
$mail->addAddress($email, $PatientName);     // Add a recipient
//$mail->addAddress('ellen@example.com');               // Name is optional
//$mail->addReplyTo('info@example.com', 'Information');
//$mail->addCC('cc@example.com');
//$mail->addBCC('bcc@example.com');

//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
$mail->isHTML(true);                                  // Set email format to HTML

$mail->Subject = "Drug Addict Counselling System 
                   (Appointment Registration)";
$mail->Body    = "<h3>Appointment ID - ".$Appointment_Id." <br>Patient Name - ".$PatientName." <br>Counsellor Name - ".$counseller_name." <br>Date -  ".$date."<br>Time - ".$time_slat."</h3>";
//$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

if(!$mail->send()) {
    echo 'Message could not be sent.';
    echo 'Mailer Error: ' . $mail->ErrorInfo;
} else {
    echo 'Message has been sent';
	?> 
	<script>
		window.location.href="razorpay/index.php";
	</script><?php
}
?>

