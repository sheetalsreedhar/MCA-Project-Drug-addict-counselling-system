

<html>
<head>
<title>Login form design</title>
<link rel="stylesheet" type="text/css" href="style.css">
<body>
<center>
<div class="loginbox">
<img src="avatar.png" class="avatar" alt="avatar" height="150" width="150">
<h1>Login here</h1>
<form name="f1" onclick = "homepage.html" action = "authentication.php" method = "POST">
<p>Username</p>
<input type="text" name="username" placeholder= "Enter Username">
<p>Password</p>
<input type="password" name="password" placeholder= "Enter Password">
<p><br><input type="submit" name="submit" value="Login" style="background-color:green;border-color:green;color:white" onclick="login1()"></br></p>
<br><a href="index.php">Forgot Password?</a></br>
<br><a href="signup.html">Dont have an account?</a></br>
</center>
<script language="Javascript">
function login1()
{
    var status="false";
	var pwd=/(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6}/;
	if(document.f1.password.value.search(pwd)==-1)
	{
	    alert("Incorrect username or password");
    }
	return status;
}
</script>
</form>
</div>
</body>
</head>
</html>
