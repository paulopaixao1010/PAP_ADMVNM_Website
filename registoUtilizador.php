<?php header("Content-type: text/html; charset=utf-8"); ?>
<?php
include("config.php");
$error=0;
$error1=0;
if($_SERVER["REQUEST_METHOD"] == "POST")
{
    // username and password sent from Form
    $username=mysqli_real_escape_string($con,$_POST['username']);
    $passwordaux=mysqli_real_escape_string($con,$_POST['password']);
	//$passwordaux = str_replace(" ","",$passwordaux);	
    $password=md5($passwordaux); // Encrypted Password

		
	$sql="SELECT id FROM admin WHERE username='$username'";
    $result2 = $con->query($sql);
	$count=mysqli_num_rows($result2);
	
    if($count>0)
	{
		$error1=1;
	}
	else 
	{
	    if(empty($username) || empty($passwordaux)) 
		{
			$error=1;
		}
		else 
		{
			$sql="Insert into admin(username,passcode) values('$username','$password');";
			$result=mysqli_query($con,$sql);
			echo "Registou com sucesso";
			header("Location:entrada.php"); 
		}
	}
}
?>
<head>
<link rel="stylesheet" href="styles.css">
<?php header("Content-type: text/html; charset=utf-8"); ?>
</head>
<style>
body{
	margin:0;
	font-family: Roboto, sans-serif;
}
</style>
<body>
<h2>ADC Vila Nova de Monsarros</h2>
<h3>Registar login</h3>
<table>
    <tr>
        <form action="registoUtilizador.php" method="post">
            <td><label style="font-family:arial; font-weight:bold">Login:</label></td>
            <td><input type="text" name="username"/></td>
    </tr>
    <tr>
        <td><label style="font-family:arial; font-weight:bold">Password:</label></td>
        <td><input type="password" name="password"/></td>
    </tr>
    <tr><td><input type="submit" value="Registar" /></td></tr>
    <tr><td><a href="main.php" /><input type="button" value="Sair" /></td></tr>
    
</table>
</form>
<tr>
    <?php if (isset($error)){if ($error==1){echo "<font color='red'>Dados por preencher.</font>"; }}?>
    <?php if (isset($error1)){if ($error1==1){echo utf8_encode("<font color='red'>Login j? existe!</font>");}}?>	
</tr>
</body>
