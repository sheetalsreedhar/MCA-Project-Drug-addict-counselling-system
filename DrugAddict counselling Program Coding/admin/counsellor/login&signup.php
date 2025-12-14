<?php
 include_once'dbconfig.php';
if(isset($_POST['submit'])){
$fname=$_POST['fname'];
$lname= $_POST['lname'];
$gender= $_POST['gender'];
$email= $_POST['email'];
$exp= $_POST['exp'];
$prof= $_POST['prof'];
$add= $_POST['add'];
$number= $_POST['number'];
$psw= $_POST['psw'];
$cpsw= $_POST['cpsw'];

	 $sql = "INSERT INTO `counsellor`(`fname`, `lname`, `email`, `number`,`exp`, `prof`, `add`, `gender`, `psw`, `cpsw`) VALUES 
									 ('$fname','$lname','$email','$number','$exp','$prof','$add','$gender','$psw','$cpsw')";
	
		 
		 if(mysqli_query($connection,$sql))
		 {  
           $_SESSION['email'] = $email;
		   $message = "Successfully loggedin...!!";
           echo "<script>
           alert('$message');
           window.location.href='home.html';
           </script>";
        exit;
        }  
	 else 
	 { 
           echo "error";
		   $sql."<br>".mysqli_error($connection);
	 }
		 
	 mysqli_close($connection);
}

?>
