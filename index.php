<?php

echo "<a href='./minhas.php'>Página Inicial</a> | <a href='./alterarsenha.php'>Alterar senha</a> | <a href='?sair'/>Logout</a><br><br>";
include_once 'dbconfig.php';
/*if($_SESSION['login'] != true) {
    header('Location: index2.php');
    die();
} 

*/


/*        
        if(isset($_GET['sair'])){
            unset($_SESSION);
            session_destroy();
            header('Location: index.php');
            die();
        }


 */
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Página de Login</title>
<link rel="stylesheet" href="style.css" type="text/css" />
</head>
    
    
<body>
<center>

<div id="header">
 <div id="content">
    <label>Bem-vindo ao sistema de Artesão</label>
    </div>
</div>
<div id="body">
 <div id="content">

 
  
     
    <form method="post">


    <table align="center">
    <tr>
    
    </tr>
    
    <tr>
    <td><input type="text" name="usuario" id="usuario" placeholder="Digite seu login" /></td>
    <td><input type="password" name="senha" id="senha" placeholder="Digite sua senha" /></td>
    </tr>    
	
	    
        
        
    <td><button type="submit" name="btn-save"><strong>Acessar</strong></button></td>
    </tr>
    </table>
    </form>
    </div>
</div>

</center>


<?php


if(isset($_POST['btn-save']))
{
 // variables for input data


$usuario = $_POST['usuario'];
$senha = $_POST['senha'];
$sql = $pdo->prepare("SELECT * FROM usuarios WHERE login = ?");
$sql->execute(array($usuario));

if($sql->rowCount() == 1){
    $info = $sql->fetch();
    if($senha == $info['senha']) {
        $_SESSION['login'] = true;
        $_SESSION['usuario'] = $info['login'];
        header("Location: minhas.php");
        die();
    }else{
        //Erro
        echo '<div class="box_erro_login"><p><i class="fas fa-exclamation-circle"></i> Usuário ou senha incorretos!</p></div>';
    }
}else{
    //Erro
    echo '<div class="box_erro_login"><p><i class="fas fa-exclamation-circle"></i> Usuário não encontrado.</p></div>';
}

}

 

?>