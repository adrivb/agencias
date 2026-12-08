


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Curso de Telemarketing - FGTAS</title>
<link rel="stylesheet" href="style.css" type="text/css" />
</head>
<body>
<center>

<div id="header">
 <div id="content">
		<label>Curso de Telemarketing - FGTAS</label>
    </div>
</div>
<div id="body">
 <div id="content">
    
    <table align="center">
    <tr>
    <?php


 session_start();
 
 
// if ($_SESSION['cadastrado'] == 'sim') {
//     echo 'sim';
// }    
// else {
//     echo 'nao';
// }
// 
 //var_dump($_SESSION);
 
 if ($_SESSION['cadastrado'] == 'sim') {    
    $to = $_SESSION['email'];
    $subject = "Cadastro no curso de Telemarketing realizado com sucesso";

    $message = "
    <html>
    <head>
    <title>Curso de Telemarketing - FGTAS</title>
    </head>
    <body>
    <p>Curso de Telemarketing - FGTAS</p>".$_SESSION['session']."
    </body>
    </html>
    ";

    // Always set content-type when sending HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

    // More headers
    $headers .= 'From: <sistemas@fgtas.rs.gov.br>' . "\r\n";


    mail($to,$subject,$message,$headers);
     
 }
 
     echo $_SESSION['session'];



$_SESSION = array();
unset($_SESSION);
session_destroy();
 
 ?>
    </tr>
    
    </table>
    
    </div>
</div>
<a href="http://www.intranet.fgtas.rs.gov.br/telemarketing2/">Página Inicial</a><br><br><br>
</center>
</body>
</html>