<?php
 include_once'dbconfig.php';
 if(isset($_POST['Submit'])){
$Appointment_Id=$_POST['Appointment_Id'];
$PatientName= $_POST['PatientName'];
$Age= $_POST['Age'];
$PhoneNumber= $_POST['mobile'];
$counsellorname= $_POST['counsellorname'];
$Email= $_POST['Email'];
$Gender= $_POST['Gender'];
$date= $_POST['date'];
if(isset($_POST['checkbox1'])){
	$chkbox=$_POST['checkbox1'];
}else if(isset($_POST['checkbox2'])){
	$chkbox=$_POST['checkbox2'];
}else if(isset($_POST['checkbox3'])){
	$chkbox=$_POST['checkbox3'];
}else if(isset($_POST['checkbox4'])){
	$chkbox=$_POST['checkbox4'];
}else if(isset($_POST['checkbox5'])){
	$chkbox=$_POST['checkbox5'];
}else if(isset($_POST['checkbox6'])){
	$chkbox=$_POST['checkbox6'];
}else if(isset($_POST['checkbox7'])){
	$chkbox=$_POST['checkbox7'];
}else if(isset($_POST['checkbox8'])){
	$chkbox=$_POST['checkbox8'];
}


	 $sql = "INSERT INTO `appointment`(`Appointment_Id`, `PatientName`, `Age`, `counsellorname`, `phone`, `Email`, `Gender`, `date`, `time`) VALUES
										('$Appointment_Id', '$PatientName', '$Age', '$counsellorname','$PhoneNumber' ,'$Email', '$Gender', '$date', '$chkbox')";
	
		 
		 if(mysqli_query($connection,$sql))
		 {  
		  ?>
		  <script>
		  var Appointment_Id="<?php echo $Appointment_Id; ?>";
		  var PatientName="<?php echo $PatientName; ?>";
		  var counseller_name="<?php echo $counsellorname; ?>";
		  var date="<?php echo $date; ?>";
		  var chkbox="<?php echo $chkbox; ?>";
		  var Email="<?php echo $Email; ?>";
		   alert(' Appointment successfull');
		   window.location.href="./phpmailer/phpmailtest.php?Appointment_Id="+Appointment_Id+"&PatientName="+PatientName+"&counseller_name="+counseller_name+"&date="+date+"&chkbox="+chkbox+"&email="+Email;
		   </script>
		  <?php
        }  
	 else 
	 { 
           echo "error";
		   $sql."<br>".mysqli_error($connection);
		 }
		 
	 mysqli_close($connection);
}

?>


