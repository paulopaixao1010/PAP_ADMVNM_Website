<?php

// Starting session
session_start();
if((isset ($_SESSION['username']) == true) or (isset ($_SESSION['password']) == true))
{
    unset($_SESSION['username']);
    unset($_SESSION['password']);
	header('location:admin.php');
    
}
include("config.php");

if($_SERVER["REQUEST_METHOD"] == "POST")
{
// username and password sent from Form
    $username=mysqli_real_escape_string($con,$_POST['username']);
    $password=mysqli_real_escape_string($con,$_POST['password']);
    $password=md5($password); // Encrypted Password
    $sql="SELECT id FROM admin WHERE username='$username' and passcode='$password'";
    $result2=mysqli_query($con,$sql);
    $count=mysqli_num_rows($result2);

    if($count==1)
    {
        $_SESSION['username'] = $username;
        $_SESSION['password'] = $password;
        echo $username;
		header("location: entrada.php");
    }
    else
    {
        $error="<font color='red'>Login não encontrado!</font>";
        unset ($_SESSION['username']);
        unset ($_SESSION['password']);
    }
}
?>
<html lang="en">
<head>
	<title>Admin</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="bootsrap/Login_v10/images/icons/favicon.ico"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="bootsrap/Login_v10/vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="bootsrap/Login_v10/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="bootsrap/Login_v10/fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="bootsrap/Login_v10/vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="bootsrap/Login_v10/vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="bootsrap/Login_v10/vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="bootsrap/Login_v10/vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="bootsrap/Login_v10/css/util.css">
	<link rel="stylesheet" type="text/css" href="bootsrap/Login_v10/css/main.css">
<!--===============================================================================================-->
</head>
<body>
	<table>
		<th><a href="index.php" /><input type="button" value="Sair" class= "input-gestor" /></th>
	</table>
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100 p-t-50 p-b-90">
				<form class="login100-form validate-form flex-sb flex-w" action="admin.php" method="post">
					<span class="login100-form-title p-b-51">
						ADC Vila Nova de Monsarros
					</span>

					
					<div class="wrap-input100 validate-input m-b-16" data-validate = "Username is required">
						<input class="input100" type="text" name="username" placeholder="Username">
						<span class="focus-input100"></span>
					</div>
					
					
					<div class="wrap-input100 validate-input m-b-16" data-validate = "Password is required">
						<input class="input100" type="password" name="password" placeholder="Password">
						<span class="focus-input100"></span>
					</div>
					
					<div class="container-login100-form-btn m-t-17">
						<button class="login100-form-btn">
							Login
						</button>
					</div>

				</form>
			</div>
		</div>
	</div>
	
</body>
</html>