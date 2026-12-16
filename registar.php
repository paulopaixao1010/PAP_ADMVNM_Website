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
 
/*function fetch_data()  
 {  
	 include "config.php";
      $output = '';  
      $sql = "SELECT * FROM trabalhador";  
      $result = mysqli_query($conn, $sql);  
      $i=0;
      while($row = mysqli_fetch_array($result))  
      {       
      $output .= '<tr>  
                        <td>'.$row["idFuncionario"].'</td>  
						<td>'.$row["nome"].'</td>  
						<td>'.$row["morada"].'</td>  
						<td>'.$row["codPostal"].'</td>  
						<td>'.$row["genero"].'</td>  
						<td>'.$row["dataNascimento"].'</td> 
						<td>'.$row["telefone"].'</td>  
						<td>'.$row["nif"].'</td>  
						<td>'.$row["ss"].'</td>  
						<td>'.$row["estadoCivil"].'</td>  
						<td>'.$row["email"].'</td> 
                     </tr>';  
      }  
      return $output;  
 }   
 
if(isset($_POST["gerar_pdf"]))  
		{  
		  require_once('tcpdf/tcpdf.php');
		  $obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
		  $obj_pdf->SetCreator(PDF_CREATOR);  
		  $obj_pdf->SetTitle("Exportar dados da tabela para PDF utilizando a biblioteca TCPDF em PHP");  
		  $obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
		  $obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
		  $obj_pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));  
		  $obj_pdf->SetDefaultMonospacedFont('helvetica');  
		  $obj_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);  
		  $obj_pdf->SetMargins(PDF_MARGIN_LEFT, '5', PDF_MARGIN_RIGHT);  
		  $obj_pdf->setPrintHeader(false);   
		  $obj_pdf->setPrintFooter(array(0,64,0), array(0,64,128));	  
		  $obj_pdf->SetAutoPageBreak(TRUE, 10);  
		  $obj_pdf->SetFont('helvetica', '', 12); 
		  $obj_pdf->AddPage('L','A4');  
		  $content = '';  
		  $content .= '  
		  <h3 align="center">Exportar dados da tabela para PDF utilizando a biblioteca TCPDF em PHP</h3><br /><br />  
		  <table border="1" cellspacing="0" cellpadding="5">  
			   <tr>  
					<th width="5%">ID</th>  
					<th width="7%">Nome</th>  
					<th width="10%">Morada</th>  
					<th width="10%">CodPostal</th>
					<th width="10%">Genero</th>  
					<th width="10%">Data Nascimento</th>
					<th width="10%">Telefone</th>
					<th width="11%">NIF</th>
					<th width="10%">SS</th>
					<th width="10%">Estado Civil</th>
					<th width="12%">Email</th>
			   </tr>';  
		  $content .= fetch_data();  
		  $content .= '</table>';  
		  $obj_pdf->writeHTML($content); 
		  ob_end_clean(); 
		  
		  $obj_pdf->Output('funcionarios.pdf', 'I');  
		  
		}
*/
switch (get_post_action('enviar'))
{
	case 'enviar':
        $nome=$_POST['nome'];
		$dataNascimento=$_POST['dataNascimento'];
		$idModalidade=$_POST['idModalidade'];
		$modalidade=$_POST['modalidade'];
		$telefone=$_POST['telefone'];
		$email=$_POST['email'];
		
		$sql="INSERT INTO form (nome, dataNascimento, idModalidade, telefone, email) VALUES ('$nome', '$dataNascimento', '$idModalidade', '$telefone', '$email')";
		$result = mysqli_query($con, $sql)	or die ("Impossivel inserir produto: ".mysqli_error($con));
		
		$sql2="SELECT * FROM modalidades WHERE idModalidade=$idModalidade";
		$result2 = mysqli_query($con, $sql2)	or die (mysqli_error($con));
		
		$row2 = $result2->fetch_assoc();
		
		$modalidade = $row2['modalidade'];
		
		@require('class.phpmailer.php');
      
        
  
        //-----MAIL-----//
        
        $mail = new PHPMailer();
         // Define o método de envio
         $mail->Mailer = "smtp";
         //  $mail-> IsSMTP(); 
         // Define que os emails enviadas utilizarão SMTP Seguro tls
         $mail->SMTPSecure = "ssl";
         // Define que o Host que enviará a mensagem
         $mail->Host = "smtp.gmail.com";
         //Define a porta utilizada pelo Gmail para o envio autenticado
         $mail-> Port ="465";
         // Deine que a mensagem utiliza método de envio autenticado
         $mail->SMTPAuth = "true";
         // Define que a codificação do conteúdo da mensagem será utf-8
         //$mail->CharSet    = "utf-8";
         // Define o usuário autenticado responsável pelo envio
         $mail->Username = "projetophpmail@gmail.com";
		 // Define a senha deste user citado acima   (falta colocar password)
         $mail->Password = 'projeto123';
        // Defina o email e o nome que aparecerá como remetente no cabeçalho
          $mail->From ="projetophpmail@gmail.com";
          $mail->FromName   = "Serviço de Registo";
          // Assunto da mensagem
          $mail->Subject = "Inscricao";
         //mensagem
         $mail-> Body = "Nome: ".$_POST["nome"].
						" <br> Data de Nascimento: " .$_POST["dataNascimento"].
						" <br> Modalidade: " .$modalidade.
						" <br> Telefone: " .$_POST["telefone"].
						" <br> Email: " .$_POST["email"];
         // $mail->AddBCC('teste@teste.pt', 'Assunto'); // Cópia Oculta
        //$mail->CharSet = 'iso-8859-1'; // Charset da mensagem (opcional)
         $mail->IsHTML(true); // Define que o e-mail será enviado como HTML
        //$mail->Body = "Este é o corpo da mensagem de teste, em <b>HTML</b>! <br />    
         // Defina o email e o nome que aparecerá como remetente no cabeçalho
         // $mail-> SetFrom($senderEmail,$_POST["nome"]);              
         //Define o email que receberá resposta desta mensagem, quando o destinatário responder
         //$mail->AddReplyTo($_POST["email"], $_POST["nome"]);
         $mailDestino="projetophpmail@gmail.com";         
         $mail-> AddAddress($mailDestino);
         //Se envio com sucesso
         if ($mail-> Send())
         {
    	      echo " <font color ='green' size='4'>Enviado com sucesso a ";
              echo "\""."<b>".$mailDestino."</b></font>"."\"";
              $mail->ClearAddresses();
         }
         else
         {   
              echo "<font color ='red' size='4'><br>Erro ao enviar email:</font>" .$mail->ErrorInfo;
              $_SESSION["envio_result"]=-1;  
         }
         echo "<HR>";  
          // Limpa os destinatários e os anexos
          $mail->ClearAllRecipients();
          $mail->ClearAttachments();
		
		header('Location: inscricao.php');
		exit;

	break;
	
 } 

 
?>