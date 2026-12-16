<html>
    <body>
        <?php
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
          $mail->From ="ADCVNM website";
          $mail->FromName   = "Serviço de Registo";
          // Assunto da mensagem
          $mail->Subject = "Sugestao";
         //mensagem
         $mail-> Body = "Mail remetente: ".$_POST["email"]." <br> Mensagem: " .$_POST["msg"];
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
        
		header('Location: index.php');
		exit;

        ?>
        
        
    </body>
</html>