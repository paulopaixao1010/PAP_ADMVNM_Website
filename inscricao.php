<?php
	session_start();
	
	include_once("config.php");

	function get_post_action($name)
	{
		$params = func_get_args();

		foreach ($params as $name) 
		{
		   if (isset($_POST[$name])) {
			 return $name;
			}
		 }
	}						
?>

<!DOCTYPE html>
<html>
<head>
	<title>Inscrição</title>
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="styles/style.css">
	<script src="https://kit.fontawesome.com/b7641fb270.js" crossorigin="anonymous"></script>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta charset="UTF-8">
</head>
<body>
<header>

<div class="container wmed">
	
	<div class="logo">
		<a href="index.php">
			<img src="images/logo/logo_clube.png" alt="" class="img">
		</a>
	</div>
	
	<div class="menu-holder">
		<ul class="menu"> 
			<li><a href="historia.php">História</a></li>  
			<li><a href="complexodesportivo.php">Complexo Desportivo</a></li>    
			<li><a href="#modalidades">Modalidades</a>
			<ul class="submenu-1">       
				<li><a href="futebol.php">Futebol</a></li>           
				<li><a href="futsal.php">Futsal</a></li> 
		    </ul>                              
			<li><a href="inscricao.php">Inscrição</a></li>
		</ul>                     
	</div>
</div>
</header>
<div class="inscricao wmed">
<div class="imagem"><img src="images/inscricao/2.jpg"></div>
	<h1>Inscreve-te</h1>
	<form name="formul" action="registar.php" method="post" enctype="multipart/form-data">
					<div class="nome">
						<div class="text">Nome</div>
						<input type="text" name ="nome" id="nome" pattern="^[A-Za-záàâãéèêíïóôõöúçñÁÀÂÃÉÈÍÏÓÔÕÖÚÇÑ ]+" required>
					</div>
					<div class="nome">
						<div class="text">Data de Nascimento</div>
						<input name="dataNascimento" id="dataNascimento" type="date"/>
					</div>
					<div class="nome">
						<div class="text">Modalidade</div>
							<select name="idModalidade" value="modalidade">
							<?php
								$sql2 = mysqli_query($con, "SELECT * FROM modalidades");
								while ($row = $sql2->fetch_assoc()){
							?>
								<option value="<?php echo $row['idModalidade'];?>"><?php echo $row['modalidade']; ?></option>
							<?php
							}
							?>
							</select>
					</div>
					<div class="nome">
						<div class="text">Telefone</div>
						<input type="text" name ="telefone" id="telefone" required>
					</div>
					<div class="nome">
						<div class="text">Email</div>
						<input type="email" name ="email" id="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
					</div>
					<div class="btn">
						<button type="submit" name="enviar" >Enviar</button>
					</div>
				</form>
	<!--<form method="POST" action="">
			<div class="nome">
				<label for="name" class="text">Nome </label>
				<input type="text" name="nome" id="nome" class="text" required />
			</div>
			<br>
			<div class="nome">
				<label for="birth_date" class="text">Data Nascimento </label>
				<input name="data" id="data" type="date" class="text"/>
			</div>
			<br>
			<div class="nome">
				<label for="pincode" class="text">Modalidade </label>
				<select id="cars" name="cars">
					<option value="Futebol">Futebol</option>
					<option value="Futsal">Futsal</option>
				</select>
			</div>
			<br>
			<div class="nome">
				<label for="pincode" class="text">Telefone </label>
				<input type="text" name="telefone" id="telefone" class="text"/>
			</div>
			<br>
			<div class="nome">
				<label for="email" class="text">Email </label>
				<input type="email" name="email" id="email"/>
			</div>
			<br>
			<div class="btn">
				<button type="submit" name="enviar" >Enviar</button>
			</div>
	</form>-->
</div>

<footer>
	<div class="main-content wmed">
		<div class="left box">
		<h2>Páginas</h2>
			<div class="footer-content">
				<ul>
					<li><a href="index.php">Página Inicial</a></li>
					<li><a href="historia.php">História</a></li>
					<li><a href="complexodesportivo.php">Complexo Desportivo</a></li>
					<li><a href="futsal.php">Futsal</a></li>
					<li><a href="futebol.php">Futebol</a></li>
					<li><a href="inscricao.php">Inscrição</a></li>
				</ul>
				<div class="social">
					<a href="https://www.facebook.com/adcvnm"><span class="fab fa-facebook-f"></span></a>
					<a href="https://www.instagram.com/adc.vilanovademonsarros/"><span class="fab fa-instagram"></span></a>
				
				</div>
			</div>
		</div>
		<div class="center box">
			<h2>Morada</h2>
			<div class="footer-content">
				<div class="place">
					<span class="fas fa-map-marker-alt"></span>
					<span class="text">R. Casais, Vila Nova de Monsarros</span>
				</div>
				<div class="phone">
					<span class="fas fa-phone-alt"></span>
					<span class="text">+351 965324360</span>
				</div>
				<div class="email">
					<span class="fas fa-envelope"></span>
					<span class="text">geral@adcvnm.pt</span>
				</div>
			</div>
		</div>
		<div class="right box">
			<h2>Contacte-nos</h2>
			<div class="footer-content">
				<form name="formul" action="dadosFormulario.php" method="post" enctype="multipart/form-data">
					<div class="email">
						<div class="text">Email *</div>
						<input type="email" name ="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
					</div>
					<div class="msg">
						<div class="text">Mensagem *</div>
						<textarea rows="2" cols="25" name="msg" required></textarea>
					</div>
					<div class="btn">
						<button type="submit" name="enviar" >Enviar</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</footer>

</body>
</html>