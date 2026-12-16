<?php
include_once("config.php");

session_start();
if((!isset ($_SESSION['username']) == true) and (!isset ($_SESSION['password']) == true))
{
    unset($_SESSION['username']);
    unset($_SESSION['password']);
	header('location:admin.php');
    
}

if(isset($_POST['update']))
{
	$idJogador = mysqli_real_escape_string($con, $_POST['idJogador']);
	$Pnome = mysqli_real_escape_string($con, $_POST['Pnome']);
    $Unome = mysqli_real_escape_string($con, $_POST['Unome']);
	$numero = mysqli_real_escape_string($con, $_POST['numero']);
    $idModalidade = mysqli_real_escape_string($con, $_POST['idModalidade']);
    $idPosicao = mysqli_real_escape_string($con, $_POST['idPosicao']);
	//$imagem = file_get_contents($con, $_FILES['imagem']['tmp_name']);
	$tmpname = $_FILES['imagem']['tmp_name'];
	$fp = fopen($tmpname, 'r');
	$imagem = fread($fp, filesize($tmpname));
	$imagem = addslashes($imagem);
	fclose($fp);
    
     if(empty($Pnome) || empty($Unome) || empty($numero) || empty($idModalidade) || empty($idPosicao) || empty($imagem)) {

        if(empty($Pnome)) {
            echo "<font color='red'>Primeiro Nome por preencher.</font><br/>";
        }

        if(empty($Unome)) {
            echo "<font color='red'>Ultimo Nome por preencher.</font><br/>";
        }

        if(empty($numero)) {
            echo "<font color='red'>Numero por preencher.</font><br/>";
        }

        if(empty($idModalidade)) {
            echo "<font color='red'>Modalidade por preencher.</font><br/>";
        }
		
		if(empty($idPosicao)) {
            echo "<font color='red'>Posicao por preencher.</font><br/>";
        }
		
		if(empty($imagem)) {
            echo "<font color='red'>Imagem por preencher.</font><br/>";
        }

        echo "<br/><a href='javascript:self.history.back();'>Voltar</a>";
    } else {
            $result = mysqli_query($con, "UPDATE jogador SET Pnome='$Pnome',Unome='$Unome',numero='$numero',idModalidade='$idModalidade',idPosicao='$idPosicao' ,
			imagem='$imagem' WHERE idJogador='$idJogador'");
        header("Location: entrada.php");
    }
}


?>
<?php
$idJogador = $_GET['idJogador'];

$result = mysqli_query($con, "SELECT * FROM jogador AS j, modalidades AS m, posicoes AS p WHERE j.idJogador=$idJogador AND j.idModalidade=m.idModalidade AND j.idPosicao=p.idPosicao");

while($res = mysqli_fetch_array($result))
{
    $Pnome = $res['Pnome'];
    $Unome = $res['Unome'];
	$numero = $res['numero'];
    $idModalidade = $res['idModalidade'];
	$modalidade = $res['modalidade'];
    $idPosicao = $res['idPosicao'];
	$posicao = $res['posicao'];
	$imagem = $res['imagem'];
}
?>
<html>
<head>
    <title>Editar dados</title>
	<link rel="stylesheet" href="styles/style.css">
</head>

<body>
<h2>Editar Jogador</h2>
<form action="edit.php" method="post" name="form" enctype="multipart/form-data">
    <table border="0">
		<tr>
            <td>Primeiro Nome</td>
            <td><input type="text" class= "input-gestor" name="Pnome" size="50" id="Pnome" size=5 value="<?php echo $Pnome;?>" required/></td>
        </tr>
        <tr>
            <td>Ultimo Nome</td>
            <td><input type="text" class= "input-gestor" name="Unome" size="50" id="Unome" value="<?php echo $Unome;?>" required/></td>
        </tr>

        <tr>
            <td>Numero</td>
            <td><input type="text" class= "input-gestor" name="numero" size="50" id="numero" value="<?php echo $numero;?>" required/></td>
        </tr>
		<tr>
            <td>Modalidade</td>
            <td>
                <select class= "input-gestor" name="idModalidade" value="<?php echo $idModalidade;?>">
				<?php
					$sql2 = mysqli_query($con, "SELECT * FROM modalidades");
					
					while ($row = $sql2->fetch_assoc()){?>
					<option value="<?php echo $row['idModalidade'];?>">
					<?php echo $row['idModalidade']." - ".$row['modalidade']; ?>
					</option>
					<?php
						}
					?>
					<option selected="selected" ><?php echo $idModalidade." - ".$modalidade;?></option>
			</select>
            </td>
        </tr>
        <tr>
            <td>Posicao</td>
            <td>
                <select class= "input-gestor" name="idPosicao" value="<?php echo $idPosicao;?>">
				<?php
					$sql2 = mysqli_query($con, "SELECT * FROM posicoes");
					while ($row = $sql2->fetch_assoc()){?>
					<option value="<?php echo $row['idPosicao'];?>"><?php echo $row['idPosicao']." - ".$row['posicao']; ?>
					</option>
					<?php
						}
					?>
					<option selected="selected" ><?php echo $idPosicao." - ".$posicao;?></option>
			</select>
            </td>
        </tr>
        <tr>	
			<td><input type="hidden" name="MAX_FILE_SIZE" value="99999999"/></td>
			<td><input name="imagem" type="file"/></td>
		</tr>
		<tr>
            <th><input type="hidden" class= "input-gestor" name="idJogador" size="4" value=<?php echo $_GET['idJogador'];?>></th>
			
			
            <th><input type="submit" class= "input-gestor" name="update" value="Atualizar"></th>
        </tr>
        <tr><th></th><th><a href="entrada.php" /><input class= "input-gestor" type="button" value="Sair" /></th></tr>
    </table>

</form>
</body>
</html>
