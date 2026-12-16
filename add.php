<?php

include_once("config.php");

session_start();
if((!isset ($_SESSION['username']) == true) and (!isset ($_SESSION['password']) == true))
{
    unset($_SESSION['username']);
    unset($_SESSION['password']);
	header('location:admin.php');
    
}

$logado = $_SESSION['username'];

include_once("config.php");

if(isset($_POST['Submit'])) {
    $Pnome = mysqli_real_escape_string($con, $_POST['Pnome']);
    $Unome = mysqli_real_escape_string($con, $_POST['Unome']);
	$numero = mysqli_real_escape_string($con, $_POST['numero']);
    $idModalidade = mysqli_real_escape_string($con, $_POST['idModalidade']);
    $idPosicao = mysqli_real_escape_string($con, $_POST['idPosicao']);
	$imagem = file_get_contents($_FILES['imagem']['tmp_name']);
	$imagem = addslashes($imagem);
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

        $sqlString= "INSERT INTO jogador (Pnome,Unome,numero,idModalidade,idPosicao,imagem) VALUES ('$Pnome','$Unome','$numero','$idModalidade','$idPosicao','$imagem')";
        $result = mysqli_query($con, $sqlString) or die('Dados não inseridos! '.mysqli_error());
		echo "<br/><a href='entrada.php'>Ver resultado</a>";
    }
	
}

?>

<html>
<head>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
    <title>Adicionar dados</title>
	<link rel="stylesheet" href="styles/style.css">
</head>

<body>
<h2>Adicionar Jogador</h2>

<form action="add.php" method="post" name="form" enctype="multipart/form-data">
    <table border="0">
		<tr>
            <td>Primeiro Nome</td>
            <td><input type="text" class= "input-gestor" name="Pnome" size="50" id="Pnome" size=5 required/></td>
        </tr>
        <tr>
            <td>Ultimo Nome</td>
            <td><input type="text" class= "input-gestor" name="Unome" size="50" id="Unome"required/></td>
        </tr>

        <tr>
            <td>Numero</td>
            <td><input type="text" class= "input-gestor" name="numero" size="50" id="numero"required/></td>
        </tr>
		<tr>
            <td>Modalidade</td>
            <td>
                <select class= "input-gestor" name="idModalidade" value="<?php echo $idModalidade;?>">
				<?php
					$sql2 = mysqli_query($con, "SELECT * FROM modalidades");
					while ($row = $sql2->fetch_assoc()){?>
					<option value="<?php echo $row['idModalidade'];?>"><?php echo $row['idModalidade']." - ".$row['modalidade']; ?>
					</option>
					<?php
						}
					?>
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
			</select>
            </td>
        </tr>
		<tr>	
			<td><input type="hidden" name="MAX_FILE_SIZE" value="99999999"/></td>
			<td><input name="imagem" type="file"/></div></td>
		</tr>
        <tr>
            <td><a style="width: fit-content"><input class= "input-gestor" type="submit" name="Submit" value="Adicionar"></a></td>
            <td><a style="width: fit-content" href="entrada.php" /><input class= "input-gestor" type="button" value="Sair" /></td>
        </tr>
	</table>
</form>

</body>
</html>




  