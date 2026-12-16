<!DOCTYPE html>
<html id="top">
<head>
	<title>Complexo Desportivo</title>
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

<section id="complexo" class="wmed">
	<div class="title-panel">	
		<h1>Complexo Desportivo</h1>
	</div>
	<br><br>
	<div class="slideshow-container">

		<div class="mySlides fade">
		  <img src="images/complexo/1.jpg" style="width:100%">
		</div>

		<div class="mySlides fade">
		  <img src="images/complexo/2.jpg" style="width:100%">
		</div>

		<div class="mySlides fade">
		  <img src="images/complexo/3.jpg" style="width:100%;">
		</div>

		<div class="mySlides fade">
		  <img src="images/complexo/4.jpg" style="width:100%;">
		</div>

<a class="prev" onclick="plusSlides(-1)">&#10094;</a>
<a class="next" onclick="plusSlides(1)">&#10095;</a>

	</div>
<br>

<div style="text-align:center">
  <span class="dot" onclick="currentSlide(1)"></span> 
  <span class="dot" onclick="currentSlide(2)"></span> 
  <span class="dot" onclick="currentSlide(3)"></span>
  <span class="dot" onclick="currentSlide(4)"></span>  
</div>

<script>
var slideIndex = 1;
showSlides(slideIndex);

function plusSlides(n) {
  showSlides(slideIndex += n);
}

function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  var i;
  var slides = document.getElementsByClassName("mySlides");
  var dots = document.getElementsByClassName("dot");
  if (n > slides.length) {slideIndex = 1}    
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";  
  }
  for (i = 0; i < dots.length; i++) {
      dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";  
  dots[slideIndex-1].className += " active";
}
</script>

<div class="map">
    <div class="map-content">
        <p class="map-title">Complexo Desportivo Vale das Cavadas</p>
        <p class="map-location">
            Localização:<br/>
            R. Casais, 3780-566<br/>
            Vila Nova de Monsarros<br/>
            Anadia</p>
    </div>
	<div class="map-content">
        <iframe
            width="100%"
            height="350px"
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3038.3200857519814!2d-8.396714884462101!3d40.40175936447347!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd2303fd6b4dab37%3A0xf2f343e5f77bde30!2sComplexo%20Desportivo%20Vale%20Das%20Cavadas!5e0!3m2!1spt-PT!2spt!4v1621532974336!5m2!1spt-PT!2spt" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe> 
        </iframe>
    </div>
</div>

<br><br>

	<div class="title-panel">	
		<h1>Inauguração do Sintético</h1>
	</div>
	
	<div class="content">
		<div class="complexo-description">
			<h2>Fevereiro de 2016</h2>
		</div>
		<div class="txt-historia">
			<p>A ADCVNM junta-se com outras associações da freguesia e ao Agrupamento de Escolas e Junta de Freguesia de 
			Vila Nova de Monsarros para fortalecer candidatura a um programa de apoio da Federação Portuguesa de Futebol. 
			A prática de futebol estaria condenada sem a instalação de um relvado sintético.</p>
		</div>
		<div class="inauguracao-img">		
			<img src="images/inauguracao/1.jpg" alt="" class="img">
		</div>	
		<div class="complexo-description">
			<h2>Abril de 2016</h2>
		</div>
		<div class="txt-historia">
			<p>Durante o aniversário, a Câmara Municipal de Anadia mostrava o seu total apoio ao projecto do sintético, 
			apesar de os resultados da candidatura aos fundos da FPF ainda não estarem divulgados.</p>
		</div>	
		<div class="complexo-description">
			<h2>Junho de 2017</h2>
		</div>
		<div class="txt-historia">
			<p>O projecto do relvado sintético não foi contemplado pela FPF, no entanto a CMA entendeu a justiça 
			e prioridade do nosso projecto, e decidiu financiar a totalidade do piso. A ADCVNM, CMD E JFVNM assinam 
			um protocolo para a implementação de um campo de relva sintética no Vale das Cavadas.</p>
		</div>
		<div class="inauguracao-img">		
			<img src="images/inauguracao/2.png" alt="" class="img">
		</div>	
		<div class="complexo-description">
			<h2>Agosto de 2017</h2>
		</div>
		<div class="txt-historia">
			<p>Inicia-se a campanha "Unidos pelo Sintético", com vista à angariação de fundos para gastos complementares 
			como iluminação, rega e drenagem. Os sócios são convidados a ajudarem o clube, comprando simbolicamente um 
			metro quadrado do piso por 25€. Todos os nomes seriam futuramente afixados no recinto para a posteridade.</p>
		</div>
		<div class="complexo-description">
			<h2>25 de Fevereiro de 2018 - Inauguração oficial</h2>
		</div>
		<div class="txt-historia">
			<p>Num dia cheio de alegria, é inaugurado finalmente o novo relvado sintético.<br>
			O dia começa com ginástica e zumba ao ar livre, passando por jogos de futebol infantil e de veteranos.<br>
			Pelo meio é descerrada a placa alusiva ao acontecimento, bem com as placas com os nomes dos sócios e 
			amigos que ajudaram a construir esta obra, nomeadamente as obras acessórias como a nova iluminação e a 
			pré-instalação de um sistema de rega.<br>
			Às 15h acontece o primeiro jogo oficial, entre ADCVNM e Ribeira Azenha em futebol sénior a contar 
			para o campeonato distrital da II divisão.</p>
		</div>
		<div class="inauguracao-img">		
			<img src="images/inauguracao/3.png" alt="" class="img">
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