<?php


$host = "localhost"; /* Nome servidor mysql */
$user = "root"; /* Utilizador */
$password = ""; /* Password */
$dbname = "inscricao"; /* nome da BD */

$con = mysqli_connect($host, $user, $password,$dbname);
// Verifica a ligação
if (!$con) {
 die("Falhou ligação à BD: " . mysqli_connect_error());
}
?>