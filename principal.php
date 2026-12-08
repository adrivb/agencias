<?php
include_once 'dbconfig.php';
    //session_start();    
    
    if($_SESSION['login'] != true) {
        header('Location: index2.php');
        die();
    } 


?>
	

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Curso Telemarketing - FGTAS</title>
<link rel="stylesheet" href="style.css" type="text/css" />
</head>
<body>
<center>

<div id="header">
 <div id="content">
    <label>Relatório de Cadastrados</label>
    </div>
</div>
<div id="body">
 <div id="content">
    
    
         
        
        
        <?php
		
        echo "Olá " . $_SESSION['usuario']."! <a href='?sair'/>Logout</a><br><br>";
        
        
        if(isset($_GET['sair'])){
            unset($_SESSION);
            session_destroy();
            header('Location: index2.php');
            die();
        }
		
        echo "<div id='titulo'>Cadastrados para o evento: Telemarketing.<br>Total de inscritos: xxxx.</b></div><br>";
        
		
  
  
  
  ?>
        
        
        

<a href="http://www.intranet.fgtas.rs.gov.br/telemarketing2/">Página Inicial</a><br><br><br>

</center>
</body>
</html>
     