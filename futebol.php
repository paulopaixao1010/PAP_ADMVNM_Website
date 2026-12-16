<?php

include("config.php");

function imprimeposicao($posicao, $modalidade){
	global $con;
$sqlJogador = "SELECT j.Pnome, j.Unome, j.numero,j.imagem, m.modalidade, p.posicao FROM jogador AS j INNER JOIN modalidades AS m 
			ON m.idModalidade=j.idModalidade INNER JOIN posicoes AS p ON p.idPosicao=j.idPosicao WHERE m.modalidade LIKE '%$modalidade' 
			AND p.posicao LIKE '%$posicao' ORDER BY j.numero ASC";
$resultJogador = mysqli_query($con, $sqlJogador);
$total_linhas = mysqli_num_rows($resultJogador);

if ($total_linhas>0) { 
	while($resJogador = mysqli_fetch_assoc($resultJogador)) {
	echo "<table>";
	echo "<tr>";
		echo "<th colspan='2'><img class ='img-jogador' width='100' height='100' src='data:image/jpeg;base64," . base64_encode( $resJogador['imagem'] ) . "' /></th>";
	echo "</tr>";
	echo "<tr>";
		echo "<td class='nomeJogador'>".$resJogador['Pnome']."</td>";
		echo "<th rowspan='2' class='numeroJogador'>".$resJogador['numero']."</th>";
	echo "</tr>";
	echo "<tr>";
		echo "<td class='nomeJogador'>".$resJogador['Unome']."</td>";
		echo "</tr>";
}}
	echo "</table>";

}

?>
				
<!DOCTYPE html>
<html id="top">
<head>
	<title>Futebol</title>
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="styles/style.css">
	<script src="https://kit.fontawesome.com/b7641fb270.js" crossorigin="anonymous"></script>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta charset="UTF-8">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script type="text/javascript" src="js/js.js"></script>
</head>
<body>
<header>

<div class="container wmed">
	
	<div class="logo">
		<a href="index.php">
			<img src="images/logo/logo_clube.png" alt="" class="img">
		</a>
	</div>
	<!--button id="btn-mobile" class="js-open-menu">Menu</button-->
	<div ID="btn-hamburger" class="js-open-menu">
		<span id="hamburger" class="js-open-menu"></span>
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
	<div class="menu-holder-mobile">
		<ul class="menu"> 
			<li><a href="historia.php">História</a></li>  
			<li><a href="complexodesportivo.php">Complexo Desportivo</a></li>    
			<li><a href="futebol.php">Futebol</a></li>           
			<li><a href="futsal.php">Futsal</a></li> 
			<li><a href="inscricao.php">Inscrição</a></li>
		</ul>  
	</div>
</div>
</header>

<section id="modalidades" class="wmed">
	<div class="title-panel">	
		<h1>Futebol</h1>
	</div>
	<div class="posicoes">
		<div class="posicoes-content">
			<h2>Guarda-Redes</h2>
				<div class="posicoes1">
				<?php
					imprimeposicao("Guarda-Redes", "Futebol");

				?>
				</div>
		</div>
		<div class="posicoes-content">
			<h2>Defesas</h2>
			<div class="posicoes1">
				<?php
					imprimeposicao("Defesa", "Futebol");

				?>
				</div>
		</div>
		<div class="posicoes-content">
			<h2>Médios</h2>
			<div class="posicoes1">
				<?php
					imprimeposicao("Medio", "Futebol");

				?>
				</div>
		</div>
		<div class="posicoes-content">
			<h2>Avançados</h2>
			<div class="posicoes1">
				<?php
					imprimeposicao("Avancado", "Futebol");

				?>
				</div>
		</div>
	</div>
	
	<a href="#top" class="top">Voltar</a>
	
</section>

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