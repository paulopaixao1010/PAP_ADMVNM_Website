<?php
//including the database connection file
include("config.php");

//getting id of the data from url
$id = $_GET['idJogador'];

//deleting the row from table
$result = mysqli_query($con, "DELETE FROM jogador WHERE idJogador=$id");

//redirecting to the display page (index.php in our case)
header("Location:entrada.php");
?>