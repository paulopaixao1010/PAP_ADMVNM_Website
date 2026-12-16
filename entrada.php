<?php

session_start();
if((!isset ($_SESSION['username']) == true) and (!isset ($_SESSION['password']) == true))
{
    unset($_SESSION['username']);
    unset($_SESSION['password']);
	
	header('location:admin.php');
    
}

$logado = $_SESSION['username'];

include_once("config.php");

?>

<html>
<head>
    <META NAME="LANGUAGE" CONTENT="PT" >
    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
	<meta charset="utf-8"/>
    <title>Entrada</title>
	<link rel="stylesheet" href="styles/style.css">
</head>
<style>
<!--body{
	margin:0;
	font-family: Roboto, sans-serif;
}-->
</style>
<body>
<h2>ADC Vila Nova de Monsarros</h2>
<table>
<tr>
    <td><a href="admin.php" /><input class= "input-gestor" type="button" value="Sair" /></a></td>
</tr>

<?php
$parametro = filter_input(INPUT_GET,"parametro");
if ($parametro){
   $parametro = "%".$parametro."%";
   $sql = "SELECT * FROM form AS c, modalidades AS u WHERE c.idModalidade=u.idModalidade AND c.nome LIKE '$parametro' ORDER BY c.nome ASC";
   $result = mysqli_query($con, $sql);
} 
else {
   $sql = "SELECT * FROM form AS c, modalidades AS u WHERE c.idModalidade=u.idModalidade ORDER BY c.nome ASC";
   $result = mysqli_query($con, $sql);
}

?>



</table>

<br>
<?php
	echo '<c style=color:#0000ff>'."Ligado: ".'</c>'.$logado
?>

<table width='100%'>
   <th colspan="6" style="font-size: 25px;">Dados Inscrição</th>
	<tr bgcolor='#0000ff'>
        <td style="color:#ffffff">Nome</td>
        <td style="color:#ffffff">Data Nascimento</td>
        <td style="color:#ffffff">Modalidade</td>
        <td style="color:#ffffff">Telefone</td>
		<td style="color:#ffffff">Email</td>
		<td style="color:#ffffff">Apagar</td>
        
    </tr>
    <?php
	$total_linhas = mysqli_num_rows($result);
    if ($total_linhas>0) {
    while($res = mysqli_fetch_array($result)) {
        echo "<tr>";
        //echo "<td>".$res['id']."</td>";
        echo "<td>".$res['nome']."</td>";
        echo "<td>".$res['dataNascimento']."</td>";

        echo "<td>".$res['modalidade']."</td>";
        echo "<td>".$res['telefone']."</td>";

        /*echo "<td><a href=edit.php?codSapatilha=".$res['codSapatilha']."><input type='button' value='Editar' /></a></td>";*/
		echo "<td>".$res['email']."</td>";
        echo "<td><a class = 'apagar-btn'href=\"delete.php?idForm=$res[idForm]\" onClick=\"return confirm('Tem a certeza que pretende apagar?')\">Apagar</a></td>";

    }}

    ?>
    <div id="conteudo">
    <p>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>">
          Filtro nome:
          <input class= "input-gestor" type="text" name="parametro"/>
          <input class= "input-gestor" type="submit" value="Procurar"/>
    </form>
    </p>
    </div>
</table>


</table>
<br><br><br><br><br>
<a href="add.php" /><input class= "input-gestor" type="button" value="Adicionar Jogador" /></a><br><br>

<table width='100%'>
		<th colspan="8" style="font-size: 25px;">Jogadores Inscritos</th>
	<tr bgcolor='#0000ff'>
        <td style="color:#ffffff">Primeiro None</td>
        <td style="color:#ffffff">Ultimo Nome</td>
        <td style="color:#ffffff">Número</td>
        <td style="color:#ffffff">Modalidade</td>
		<td style="color:#ffffff">Posicao</td>
		<td style="color:#ffffff">Imagem</td>
		<td style="color:#ffffff">Editar</td>
		<td style="color:#ffffff">Apagar</td>
        
    </tr>
    <?php
	$parametro = filter_input(INPUT_GET,"parametro");
	if ($parametro){
	$parametro = "%".$parametro."%";
	$sqlJogador = "SELECT j.idJogador, j.Pnome, j.Unome, j.numero,j.imagem, m.modalidade, p.posicao FROM jogador AS j INNER JOIN modalidades AS m 
	ON m.idModalidade=j.idModalidade INNER JOIN posicoes AS p ON p.idPosicao=j.idPosicao WHERE j.Pnome LIKE '$parametro' ORDER BY j.Pnome ASC";
	} 
	else {
	$sqlJogador = "SELECT j.idJogador, j.Pnome, j.Unome, j.numero,j.imagem, m.modalidade, p.posicao FROM jogador AS j INNER JOIN modalidades AS m 
	ON m.idModalidade=j.idModalidade INNER JOIN posicoes AS p ON p.idPosicao=j.idPosicao ORDER BY j.Pnome ASC";
	}
	$resultJogador = mysqli_query($con, $sqlJogador);
	$total_linhas = mysqli_num_rows($resultJogador);
    if ($total_linhas>0) {
    while($resJogador = mysqli_fetch_assoc($resultJogador)) {
        echo "<tr>";
        echo "<td>".$resJogador['Pnome']."</td>";
        echo "<td>".$resJogador['Unome']."</td>";
		echo "<td>".$resJogador['numero']."</td>";
        echo "<td>".$resJogador['modalidade']."</td>";
        echo "<td>".$resJogador['posicao']."</td>";
		echo "<td><img width='100' height='100' src='data:image/jpeg;base64," . base64_encode( $resJogador['imagem'] ) . "' /></td>";
        echo "<td><a href=edit.php?idJogador=".$resJogador['idJogador']."><input class= 'input-gestor' type='button' value='Editar' /></a></td>";
        echo "<td><a class = 'apagar-btn' href=\"deleteJogador.php?idJogador=$resJogador[idJogador]\" onClick=\"return confirm('Tem a certeza que pretende apagar?')\">Apagar</a></td>";
    }}

    ?>
    
</table>
</body>
</html>




