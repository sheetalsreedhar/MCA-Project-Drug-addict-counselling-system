<?php
session_start();
?>





<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>login and registration</title>
	<link rel="stylesheet" href="style.css">
	<script src="https://kit.fontawesome.com/b99e675b6e.js"></script>
</head>
<body>
<div class="wrapper">
	<div class="header">
		<div class="logo">
		<p>counsellor page</p>
		</div>
		<div class="menu">
			<ul>
			<li><a href="login.php">login</a></li>
			<li><a href="sign_up.html">sign_up</a></li>
			</ul>
		</div>
	</div>
	<div class="main_container">
		<div class="main_item login_wrap">
			<div class="title">NICE TO SEE YOU AGAIN....!</div>
			<div class="form">
			<form action="login2.php" method="POST" onsubmit="return validate();">
					<div class="form_wrap">
						<label for="uname">Username</label>
						<div class="input_field">
							<input type="email" class="input"  id="email" name="email">
							<i class="fas fa-user"></i>
						</div>
						<div class="error_msg" id="un_err_msg">
							
						</div>
					</div>
					<div class="form_wrap">
						<label for="pass">Password</label>
						<div class="input_field">
							<input type="password" class="input"  id="password" name="password">
							<i class="fas fa-key"></i>
						</div>
						<div class="error_msg" id="pw_err_msg">
							
						</div>
					</div>
					<div class="form_wrap">
					<?php

                    if(isset($_SESSION['status']) && $_SESSION['status'] !='') 
                    {
                        echo '<h2> '.$_SESSION['status'].' </h2>';
                        unset($_SESSION['status']);
                    }
                ?>
				
						<input type="submit" name="submit" value="login">
						</div>
				</form>
			</div>
		</div>
		<div class="main_item sign_up" style="display: none;">
			<div class="title">sign_up</div>
			
		</div>	
	</div>
	
</div>
<!--<script src="scripts.js"></script>-->
</body>
</html>

<?php
include('includes/login&signup.php'); 
?>