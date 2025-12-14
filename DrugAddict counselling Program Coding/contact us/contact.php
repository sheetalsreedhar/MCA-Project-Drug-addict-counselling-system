<?php
 include('dbconfig.php');
 if(isset($_POST['submit'])){
 $FirstName=$_POST['FirstName'];
$LastName= $_POST['LastName'];
$Mobilenumber= $_POST['Mobilenumber'];
$Email= $_POST['Email'];
$Message= $_POST['Message'];

	 $sql = "INSERT INTO contact(FirstName,LastName,Mobilenumber,Email,Message)values('$FirstName','$LastName','$Mobilenumber','$Email','$Message')";
	
		 
		 if(mysqli_query($connection,$sql))
		 {  
           echo " Sent successfully";
        }  
	 else 
	 { 
           echo "error";
		   $sql."<br>".mysqli_error($connection);
		 }
		 
	 mysqli_close($connection);
}

?>
