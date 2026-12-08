<?php
include_once 'dbconfig.php';
include 'funcao.php';

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];



if($usuario == 'admin' && $senha == 'fgtas@telemarketing2021') {
session_start();
$_SESSION['usuario'] = $usuario;
$_SESSION['senha'] = $senha;

header("Location: principal.php");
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
    
	

	
	
    <table align="center">
    <tr>
        
        
        <form method="POST" action="login.php">
<label>Login:</label><input type="text" name="usuario" id="usuario"><br>
<label>Senha:</label><input type="password" name="senha" id="senha"><br>
<input type="submit" value="Entrar" id="cadastrar" name="cadastrar">
</form>
        
        
   </tr>
    
    </table>
    
    </div>
</div>

<a href="http://www.intranet.fgtas.rs.gov.br/telemarketing2/">Página Inicial</a><br><br><br>

</center>
</body>
</html>
     