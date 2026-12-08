<?php
include_once 'dbconfig.php';
include 'funcao.php';

//$encerrado = 0;

$result=mysql_query("SELECT count(*) as total from telemarketing2 where localdoevento = 'telemarketing'");
$evento=mysql_fetch_assoc($result); //aqui tenho o total de inscritos no evento telemarketing
$evento = 20 - $evento['total']; //aqui tenho quantas vagas ainda restam para este evento

if ($evento == 0) echo "<script type='text/javascript'>window.location.href='encerrada.php';</script>";

$eventonome = "Curso de Telemarketing (Instrutor Joelton Nunes)";
$infoevento = "<br><br><b>Modalidade:</b> Presencial.<br><b>
    Data:</b> 18/08/2021<br><b>Horário: </b>08:30 às 12:00 e das 13:30 às 17:30<br>
<b>Local: </b>Vida Centro Humanístico<br> 
";


if(isset($_POST['btn-save']))
{
 // variables for input data
 
 $nome = $_POST['nome'];
 $telefone = $_POST['telefone'];
 $email = $_POST['email']; 
 $cpf = $_POST['cpf'];
 $localdoevento = $_POST['localdoevento'];

 
if ($evento == 0) $encerrado = 1;	 
 
 

if ($encerrado == 1) echo "<script type='text/javascript'>window.location.href='encerrada.php';</script>";
    
$result=mysql_query("SELECT count(*) as total from telemarketing2 where idfuncional = '$cpf'");
$cpfjacadastrado=mysql_fetch_assoc($result);
session_start();

//echo $carteiracadastrada['total'];exit;



if ($cpfjacadastrado['total'] > 0) //então esse funcionario já se cadastrou para este evento
{
    $dados = "<b><font color='red'>Atenção!! {$nome}. <br>Você já se cadastrou nesse evento.</font>";
    $_SESSION['session'] = $dados;
    $_SESSION['cadastrado'] = 'nao';
	echo "<script type='text/javascript'>window.location.href='cadastro.php';</script>";
    }      


    
if ($cpfjacadastrado['total'] == 0) {	
     
  $dados = "<b>{$nome}</b>, seu cadastro foi realizado com sucesso:<br>" 
 . "<br><b>CPF: </b>{$cpf}"
 . "<br><b>Telefone: </b>{$telefone}" 
 . "<br><b>E-mail: </b>{$email}"
 . "<br><b>Evento: </b>{$eventonome}"
 . "<br><b>Informações sobre o evento: </b>{$infoevento}"; 
 
 
 // sql query for inserting data into database
 if ($encerrado == 0) { 
	
	 
	$datacadastro = date('Y-m-d H:i:s');
	$sql_query = "INSERT INTO telemarketing(idfuncional,nome,email,localdoevento,datacadastro,telefone) VALUES('$cpf','$nome','$email','$localdoevento','$datacadastro','$telefone')";
	
	
	mysql_query($sql_query);
 $_SESSION['cadastrado'] = 'sim';
 
  
 $result=mysql_query("SELECT id from telemarketing where idfuncional = '{$cpf}'");
 $id=mysql_fetch_assoc($result);
 $id=$id['id'];
 $dados = $dados . "<br><br><b>Número de inscrição: {$id}</b>";
 
 echo "<script type='text/javascript'>window.location.href='cadastro.php';</script>";
 }
 
 
 
 
 
 
} 
$_SESSION['session'] = $dados;
$_SESSION['email'] = $email;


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
    <label>Curso Telemarketing - FGTAS</label>
    </div>
</div>
<div id="body">
 <div id="content">
  
     
     <div id="locais"> <b>Evento:</b>
	 
	 <?php 
			echo "{$eventonome}";
			echo "{$infoevento}";
			
     ?>

     </div>
     
    <br>
	
	<h2><font color="red">Inscrições encerradas!</font></h2>
	
    </form>
	
	
    </div>
</div>
<a href="http://www.intranet.fgtas.rs.gov.br/telemarketing2/login.php">Admin</a> | <a href="http://www.intranet.fgtas.rs.gov.br/telemarketing2/minhas.php">Verificar minha inscrição</a><br><br><br>
</center>
</body>
</html>