<?php

// Starting session
session_start();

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
<html>
<head>
    <META NAME="LANGUAGE" CONTENT="PT" >
    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
	<meta charset="utf-8"/>
    <title>ADCVNM</title>
	<link rel="stylesheet" href="styles.css">
</head>
<style>
body{
	margin:0;
	font-family: Roboto, sans-serif;
}
</style>
<body>
<h2>ADC Vila Nova de Monsarros</h2>
<form action="main.php" method="post">
    <table border="0" class="login">
        <tr>
            <td><label style="font-family:arial; font-weight:bold">Login:</label></td>
            <td><a><input type="text" name="username"/></a></td>
        </tr>
        <tr>
            <td><label style="font-family:arial; font-weight:bold">Password:</label></td>
            <td><a><input type="password" name="password"/></a></td>
        </tr>
        <tr><td><a><input type="submit" value="Login" /></a></td>
        <td><?php if (isset($error)) {echo $error;}?></td></tr>
        <!--<tr><td><a href="registoUtilizador.php" /><input type="button" value="Registar novo utilizador" /></td></tr>-->
		<tr><td><a href="index.php" /><input type="button" value="Sair" /></td></tr>
    </table>

</form>
</body>
</html>