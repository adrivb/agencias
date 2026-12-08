<?php
include_once 'dbconfig.php';
include 'funcao.php';

$eventonome = "Curso Telemarketing (Instrutor Joelton Nunes): dia 18/08/2021 - 08:30 às 12:00 e das 13:30 às 17:30";

if(isset($_POST['btn-save']))
{
 $nome = $_POST['nome'];
 $telefone = $_POST['telefone'];
 $email = $_POST['email']; 
 $cpf = $_POST['cpf'];
 $localdoevento = $_POST['localdoevento'];

    
$result=mysql_query("SELECT count(*) as total from telemarketing2 where idfuncional = '$cpf'");
$cpfjacadastrado=mysql_fetch_assoc($result);
session_start();


if ($cpfjacadastrado['total'] > 0) {
	$dados = "<b><font color='red'>Atenção!! {$nome}. <br>Você já se cadastrou nesse evento.</font>";    
	$_SESSION['session'] = $dados;
	echo "<script type='text/javascript'>window.location.href='cadastroespera.php';</script>";
}
    
if ($cpfjacadastrado['total'] == 0) {	
     
  $dados = "<b>{$nome}</b>, você está na <font color='red'><b>lista de espera</b></font>:<br>" 
 . "<br><b>CPF: </b>{$cpf}"
 . "<br><b>Telefone: </b>{$telefone}" 
 . "<br><b>E-mail: </b>{$email}"
 . "<br><b>Evento: </b>{$eventonome}";   
	 
	$datacadastro = date('Y-m-d H:i:s');
	$sql_query = "INSERT INTO telemarketing2(idfuncional,nome,email,localdoevento,datacadastro,telefone) VALUES('$cpf','$nome','$email','$localdoevento','$datacadastro','$telefone')";	
	mysql_query($sql_query);
 
  
 
 }
 
 $_SESSION['session'] = $dados;
 echo "<script type='text/javascript'>window.location.href='cadastroespera.php';</script>";
  
} 
 

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Curso Telemarketing - FGTAS</title>
<link rel="stylesheet" href="style.css" type="text/css" />
</head>
     <script type="text/javascript" src="jquery-1.2.6.pack.js"></script>
    <script type="text/javascript" src="jquery.maskedinput-1.1.4.pack.js"/></script>
    <script type="text/javascript">
	$(document).ready(function(){
		$("#cpf").mask("999.999.999-99");
		$("#fone").mask("(99) 99999-9999");
	});
    </script>
<body>
<center>

<div id="header">
 <div id="content2">
    <label>Lista de espera Curso Telemarketing</label>
    </div>
</div>
<div id="body">
 <div id="content">
  
     
     <div id="locais"> <b>* Atenção: este cadastro é <b>APENAS</b> para a lista de espera. Caso surjam novas vagas, entraremos em contato.</b>	 
	 

     </div>
     
    <br>
	
	
	
    <form method="post">
    <table align="center">
    
    <tr>
    <td><input type="text" name="nome" placeholder="Nome Completo" pattern="^[A-Za-záàâãéèêíïóôõöúçñÁÀÂÃÉÈÍÏÓÔÕÖÚÇÑ ]+$" required /></td>
    </tr>  
	<tr>
	<td><input type="text" name="telefone" id="fone" placeholder="Telefone Celular" required /></td>
    </tr>  
    <tr>
    <td><input type="email" name="email" placeholder="E-mail"/></td>
    </tr>
	<tr>
    <td><input type="text" name="cpf" placeholder="CPF" id="cpf" required /></td>
    </tr>    
    
    <input type="hidden" id="localdoevento" name="localdoevento" value="listadeespera">
        
        
        
    <td><button type="submit" name="btn-save"><strong>Cadastrar</strong></button></td>
    </tr>
    </table>
    </form>
	
	
    </div>
</div>
<a href="http://www.intranet.fgtas.rs.gov.br/telemarketing2/login.php">Admin</a> | <a href="http://www.intranet.fgtas.rs.gov.br/telemarketing2/minhas.php">Verificar minha inscrição</a><br><br><br>
</center>
</body>
</html>