<?php
include_once'dbconfig.php';
include_once'storeAppointment.php';
if(isset($_POST['delete_btn']))
{
    $Appointment_Id = $_POST["delete_Appointment_Id"];
    
	$sql = "SELECT Email FROM appointment WHERE Appointment_Id='$Appointment_Id'";
	$query_run = mysqli_query($connection, $sql);
	if(mysqli_num_rows($query_run)>0)
	{
		$result=mysqli_fetch_array($query_run);
		$Email=$result["Email"];
	}
    $query = "DELETE FROM appointment WHERE Appointment_Id='$Appointment_Id' ";
    $Execution = mysqli_query($connection, $query);

    if($Execution)
    {
       ?>
		  <script>
		   var Appointment_Id="<?php echo $Appointment_Id; ?>";
		   var Email="<?php echo $Email; ?>";
		   alert(' Cancellation successfull!!!');
		   window.location.href="./phpmailer/phpmailtest2.php?Appointment_Id="+Appointment_Id+"&email="+Email;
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
