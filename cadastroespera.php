


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Lista de Espera- FGTAS</title>
<link rel="stylesheet" href="style.css" type="text/css" />
</head>
<body>
<center>

<div id="header">
 <div id="content2">
		<label>Lista de Espera - FGTAS</label>
    </div>
</div>
<div id="body">
 <div id="content">
    
    <table align="center">
    <tr>
    <?php


 
 session_start();
 
 
	 
	 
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