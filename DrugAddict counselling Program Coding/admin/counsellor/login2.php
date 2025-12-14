<?php

 include_once'dbconfig.php';

if(isset($_POST['submit']))
{
    $email = $_POST['email']; 
    $password= $_POST['password']; 

    $query = "SELECT * FROM counsellor WHERE email='$email' AND psw='$password' LIMIT 1";
    $query_run = mysqli_query($connection, $query);

   if(mysqli_fetch_array($query_run))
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
	  $message="Invalid/username password";
	  echo "<script>
      alert('$message');
      window.location.href='login.php';
      </script>";
	  exit;
	
	}   
}

?>
