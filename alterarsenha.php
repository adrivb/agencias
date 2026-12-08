<?php
include_once 'dbconfig.php';
include_once 'funcao.php';


if($_SESSION['login'] != true) {
    header('Location: index.php');
    die();
} 


//var_dump($_SESSION['usuario']);exit;
echo "<a href='./minhas.php'>Página Inicial</a> | <a href='./alterarsenha.php'>Alterar senha</a> | <a href='?sair'/>Logout</a><br><br>";
        
        
        if(isset($_GET['sair'])){
            unset($_SESSION);
            session_destroy();
            header('Location: index2.php');
            die();
        }

?>
 

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Alterar senha</title>
<link rel="stylesheet" href="style.css" type="text/css" />
</head>
    
    
<body>
<center>

<div id="header">
 <div id="content">
    <label>Alterar senha</label>
    </div>
</div>
<div id="body">
 <div id="content">

 
<?php

$logado = $_SESSION['usuario'];
$result_msg_cont = "SELECT * FROM usuarios WHERE login='{$logado}'";
$resultado_msg_cont = $pdo->prepare($result_msg_cont);
$resultado_msg_cont->execute();
$row_msg_cont = $resultado_msg_cont->fetch(PDO::FETCH_ASSOC);




if(isset($_POST['btn-save']))
{
    
    $senha = $_POST['senha'];
    $confirmarsenha = $_POST['confirmarsenha'];

    if ($senha == $confirmarsenha) {

        try{
            $atualiza_sql = "UPDATE usuarios SET senha = ? WHERE login= ?";
            $atualiza_sql_prepare = $pdo->prepare($atualiza_sql);
            $atualiza_sql_prepare->bindParam(1, $_POST['senha']);
            $atualiza_sql_prepare->bindParam(2, $logado);
            $atualiza_sql_prepare->execute();
            echo "<p style='color:blue; font-weight:bold;'>Senha atualizada com sucesso</p>";        
        } catch (PDOException $e) {
            print $e->getMessage();
        }
        
    }
    else {
        echo "<p style='color:red; font-weight:bold;'>Erro: senhas não conferem</p>";        
    }
 
}

else {



?>

  

<form method="POST">


    <table align="center">


    <tr>
    <td><label>Login</label></td>
    <td><input type="text" name="login" id="login" value="<?php echo $logado ?>" disabled /></td>        
    </tr>         
    
    <tr>
    <td><label>Nova senha</label></td>
    <td><input type="password" name="senha" id="senha" /></td>        
    </tr>         

    <tr>
    <td><label>Confirmar senha</label></td>
    <td><input type="password" name="confirmarsenha" id="confirmarsenha" /></td>
    </tr>         

    <tr>
    <td><label>Clique para alterar a senha</label></td>
    <td><button type="submit" name="btn-save"><strong>Alterar senha</strong></button></td>
    </tr>  
        
    
    </table>
    
    </form>
    
    </div>
</div>

</center>

</body>
</html>

<?php

}
?>