<?php
 include_once'dbconfig.php';
 if(isset($_POST['submit'])){
$id	= $_POST['id'];
$Firstname= $_POST['Firstname'];
$Lastname= $_POST['Lastname'];
$PhoneNumber= $_POST['PhoneNumber'];
$email= $_POST['email'];
$password= $_POST['password'];
$Confirmpassword= $_POST['Confirmpassword'];

	 $sql = "INSERT INTO register2(id,Firstname,Lastname,PhoneNumber,email,password,Confirmpassword)values('$id','$Firstname','$Lastname','$PhoneNumber','$email','$password','$Confirmpassword')";
	
		 
		 if(mysqli_query($connection,$sql))
		 {  
		   $message = "Signedup Successfully";
           echo "<script>
           alert('$message');
           window.location.href='homepage.html';
           </script>";
           exit; 
        }  
	 else 
	 { 
           $message = "password must contain at least eight  or more characters, one number,one specialcharacter,one lowercase and one uppercase";
           echo "<script>
           alert('$message');
           window.location.href='signup.html';
           </script>";
           exit;
		   $sql."<br>".mysqli_error($connection);
		 }
		 mysqli_close($connection);
}

?>
	
