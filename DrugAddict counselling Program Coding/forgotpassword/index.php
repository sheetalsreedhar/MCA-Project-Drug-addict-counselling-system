<?php
include('connection.php');
if(isset($_POST["email"]) && (!empty($_POST["email"]))){
$email = $_POST["email"];
$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$email = filter_var($email, FILTER_VALIDATE_EMAIL);
if (!$email) {
   $error .="<p>Invalid email address please type a valid email address!</p>";
   }else{
   $sel_query = "SELECT * FROM `register2` WHERE email='".$email."'";
   $results = mysqli_query($con,$sel_query);
   $row = mysqli_num_rows($results);
   if ($row==""){
   $error .= "<p>No user is registered with this email address!</p>";
   }
  }
   if($error!=""){
   echo "<div class='error'>".$error."</div>
   <br /><a href='javascript:history.go(-1)'>Go Back</a>";
   }else{
   $expFormat = mktime(
   date("H"), date("i"), date("s"), date("m") ,date("d")+1, date("Y")
   );
   $expDate = date("Y-m-d H:i:s",$expFormat);
   $key = md5($email);
   $addKey = substr(md5(uniqid(rand(),1)),3,10);
   $key = $key . $addKey;
// Insert Temp Table
mysqli_query($con,
"INSERT INTO `password_reset_temp` (`email`, `key`, `expDate`)
VALUES ('".$email."', '".$key."', '".$expDate."');");
 
$output='<p>Dear user,</p>';
$output.='<p>Please click on the following link to reset your password.</p>';
$output.='<p>-------------------------------------------------------------</p>';
$output.='<p><a href="https://www.drugaddictcounseling.com/forgot-password/reset-password.php?
key='.$key.'&email='.$email.'&action=reset" target="_blank">
https://www.drugaddictcounseling.com/forgot-password/reset-password.php
?key='.$key.'&email='.$email.'&action=reset</a></p>'; 
$output.='<p>-------------------------------------------------------------</p>';
$output.='<p>Please be sure to copy the entire link into your browser.
The link will expire after 1 day for security reason.</p>';
$output.='<p>If you did not request this forgotten password email, no action 
is needed, your password will not be reset. However, you may want to log into 
your account and change your security password as someone may have guessed it.</p>';   
$output.='<p>Thanks,</p>';
$output.='<p>DrugAddictCounselling Team</p>';
$body = $output; 
$subject = "Password Recovery - DrugAddictCounselling.com";
 
$email_to = $email;
$fromserver = "sheetalsreedhar24@gmail.com"; 
require 'PHPMailer/PHPMailerAutoload.php';
$mail = new PHPMailer();
$mail->SMTPDebug = 4;  
$mail->isSMTP();
$mail->Host = "smtp.gmail.com"; // Enter your host here
$mail->SMTPAuth = true;
$mail->Username = "sheetalsreedhar24@gmail.com"; // Enter your email here
$mail->Password = "sheebabuloo24"; //Enter your password here
$mail->SMTPSecure = 'tls'; 
$mail->Port = 587;
$mail->IsHTML(true);
$mail->From = "sheetalsreedhar24@gmail.com";
$mail->FromName = "DrugAddictCounselling";
$mail->Sender = $fromserver; // indicates ReturnPath header
$mail->Subject = $subject;
$mail->Body = $body;
$mail->AddAddress($email_to);
if(!$mail->Send()){
echo "Mailer Error: " . $mail->ErrorInfo;
}else{
	       $message = "An email has been sent to you with instructions on how to reset your password.";
           echo "<script>
           alert('$message');
           window.location.href='index.php';
           </script>";
           exit; 
 }
   }
}else{
?>
<title>Forgot Password?</title>
<link rel="stylesheet" href="style6.css">
<body>
 <div class="wrapper">
 <div class="form-holder">
 <h2>Forgot Password?</h2>
<form action="" name="reset" method="post" class="form">
 <div class="form-group">
 <img src="img/email.png" alt="">
 <input type="text" name="email" placeholder="Email">
 </div>
 <div class="form-group">
<input type="submit" value="Reset Password">
  </div>
  <div class="form-group">
  <a href="indexlogin.php">Login</a>
 <a href="signup.html" class="right-link">Sign Up</a>
  </div>
 </form>
  </div>
    </div>
</body>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<?php } ?>