<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

$mail = new PHPMailer(true);

$mail->SMTPDebug = 2;
$mail->Debugoutput = 'html';

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'SEUEMAIL@gmail.com';
$mail->Password = 'SENHA_DE_APP';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;

$mail->setFrom('SEUEMAIL@gmail.com', 'Teste');
$mail->addAddress('SEUEMAIL@gmail.com');

$mail->Subject = 'Teste OK';
$mail->Body = 'Funcionou!';

if ($mail->send()) {
    echo 'Email enviado!';
} else {
    echo 'Erro: ' . $mail->ErrorInfo;
}
?>
