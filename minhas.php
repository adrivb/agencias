<?php
include_once 'dbconfig.php';
if($_SESSION['login'] != true) {
    header('Location: index.php');
    die();
} 
echo "<a href='./minhas.php'>Página Inicial</a> | <a href='./alterarsenha.php'>Alterar senha</a> | <a href='?sair'/>Logout</a><br><br>";
        
        
        if(isset($_GET['sair'])){
            unset($_SESSION);
            session_destroy();
            header('Location: index.php');
            die();
        }

?>
 

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Consulta artesãos</title>
<link rel="stylesheet" href="style.css" type="text/css" />
</head>
    
    
<body>
<center>

<div id="header">
 <div id="content">
    <label>Consultar cadastro de artesão</label>
    </div>
</div>
<div id="body">
 <div id="content">

 
  
     
    <form method="post">


    <table align="center">
    <tr>
    
    </tr>
    
    <tr>
    <td><input type="text" name="carteira" id="carteira" placeholder="Digite o nº da carteira" /></td>
    <td><input type="text" name="nome" id="nome" placeholder="Digite o nome do artesão" /></td>
    <td><input type="text" name="cpf" id="cpf" placeholder="Digite o CPF" /></td>
    </tr>    
	
	    
        
        
    <td><button type="submit" name="btn-save"><strong>Verificar</strong></button></td>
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
 

 $carteira = $_POST['carteira'];
 $nome = $_POST['nome'];
 $cpf = $_POST['cpf'];

 
 $mensagem = "Busca: ";
    if (!empty($carteira)) $mensagem = $mensagem . "Carteira: ".$carteira;
    if (!empty($cpf)) $mensagem = $mensagem . "; CPF: ".$cpf;
    if (!empty($nome)) $mensagem = $mensagem . "; Nome: ".$nome;



 echo "<div id='titulo'>{$mensagem}</b></div><br>";
        
            echo "<table align='center'><tr>";            
			echo "<td><b>Carteira</b></td>";
            echo "<td><b>Nome</b></td>";
            echo "<td><b>CPF</b></td>";
            echo "</tr>";
        
        //$sql = mysql_query("SELECT * FROM telemarketing2 where idfuncional like '{$cpf}' order by id");        
        //while($exibe = mysql_fetch_assoc($sql)){      
/*
            if (empty($carteira) && empty($nome) && empty($cpf)) {
                echo 'Preencha um dos campos acima';
                die;
            }
  */          





            $comandosql = "select * from artesao where 1=1";
            if (!empty($carteira)) $comandosql = $comandosql . " and numeroRegistro = {$carteira}";
            if (!empty($nome)) $comandosql = $comandosql . " and nome like '%{$nome}%'";
            if (!empty($cpf)) $comandosql = $comandosql . " and cpf = '{$cpf}'";
            $sql = $pdo->prepare($comandosql);
            $sql->execute();
            $info = $sql->fetchAll();
            foreach ($info as $key => $value){
                echo "<tr>";
                echo "<td><a href='dados.php?id={$value['numeroRegistro']}'>".$value["numeroRegistro"]."</a></td>";    
                echo "<td>".$value["nome"]."</td>";    
                echo "<td>".$value["cpf"]."</td>";
                echo "</tr>";    
            }
                  
            
        }
  echo "</table>";
  

?>

</body>
</html>