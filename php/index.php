<?php
session_start();
@require('class.phpmailer.php');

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
switch (get_post_action('enviar'))
{
  case 'enviar':
 	  /*
	- Gmail
	smtp_host: smtp.gmail.com
	smtp_port: 465 
	ssl
	- Hotmail
	smtp_host: smtp.live.com
	smtp_port: 587
	tls
	*/      
         $mail = new PHPMailer();
         // Define o método de envio
         $mail->Mailer = "smtp";
         //  $mail-> IsSMTP(); 
         // Define que os emails enviadas utilizarão SMTP Seguro tls
         $mail->SMTPSecure = $_POST["SMTPSecure"];
         // Define que o Host que enviará a mensagem
         $mail->Host = $_POST["smtp"];
         //Define a porta utilizada pelo Gmail para o envio autenticado
         $mail-> Port =$_POST["porta"];
         // Deine que a mensagem utiliza método de envio autenticado
         $mail->SMTPAuth = "true";
         // Define que a codificação do conteúdo da mensagem será utf-8
         //$mail->CharSet    = "utf-8";
         // Define o usuário autenticado responsável pelo envio
         $mail->Username = $_POST["email"];
		 // Define a senha deste user citado acima   (falta colocar password)
         $mail->Password = $_POST['password'];
        // Defina o email e o nome que aparecerá como remetente no cabeçalho
          $mail->From = $_POST["email"];
          $mail->FromName   = $_POST["nome"];
          // Assunto da mensagem
          $mail->Subject = $_POST["assunto"];
         //mensagem
         $mail-> Body = $_POST["mensagem"];
         // $mail->AddBCC('teste@teste.pt', 'Assunto'); // Cópia Oculta
        //$mail->CharSet = 'iso-8859-1'; // Charset da mensagem (opcional)
         $mail->IsHTML(true); // Define que o e-mail será enviado como HTML
        //$mail->Body = "Este é o corpo da mensagem de teste, em <b>HTML</b>! <br />    
         // Defina o email e o nome que aparecerá como remetente no cabeçalho
         // $mail-> SetFrom($senderEmail,$_POST["nome"]);              
         //Define o email que receberá resposta desta mensagem, quando o destinatário responder
         $mail->AddReplyTo($_POST["email"], $_POST["nome"]);
         $mailDestino=$_POST["destino"];         
         $mail-> AddAddress("$mailDestino");
         if(strcmp($_POST["confirma"],"Sim")==0)
         {
           $mail->ConfirmReadingTo=($_POST["email"]);
           echo "Com CONFIRMACAO de Leitura<br>";
         }  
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
          $_SESSION['mails']='';  
        break;
        default:
	    break;
}
?>
