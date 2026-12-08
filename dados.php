<?php
include_once 'dbconfig.php';
include_once 'funcao.php';
$id = filter_input(INPUT_GET,'id',FILTER_SANITIZE_NUMBER_INT);
if ($id == null) {
    echo "ERRO: nao foi localizado o artesao.";
    die;
}

if($_SESSION['login'] != true) {
    header('Location: index2.php');
    die();
} 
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
<title>Dados do artesão</title>
<link rel="stylesheet" href="style.css" type="text/css" />
</head>
    
    
<body>
<center>

<div id="header">
 <div id="content">
    <label>Dados do artesão</label>
    </div>
</div>
<div id="body">
 <div id="content">

 
<?php

$result_msg_cont = "SELECT * FROM artesao WHERE numeroRegistro=$id";
$resultado_msg_cont = $pdo->prepare($result_msg_cont);
$resultado_msg_cont->execute();
$row_msg_cont = $resultado_msg_cont->fetch(PDO::FETCH_ASSOC);




$hoje = date('Y-m-d');

$renovacao = $row_msg_cont['ProximaRenovacao'];
$renovacao_conv = converteData($renovacao);
if ($hoje > $renovacao) {
    echo "<p style='color:red'><b>Atenção: a carteira deste artesão venceu em {$renovacao_conv}.</b></p><br><br>";
} 
else {
    echo "<p style='color:blue'><b>O artesão está com a carteira em dia.<br>A validade se encerra em {$renovacao_conv}.</b></p><br><br>";
    
}


?>

  

    


    <table align="center">


    <tr>
    <td><label>Carteira</label></td>
    <td><input type="text" name="numeroRegistro" id="numeroRegistro" value="<?php if(isset($row_msg_cont['numeroRegistro'])) {echo $row_msg_cont['numeroRegistro']; } ?>"  /></td>        
    </tr>         
    
    
    <tr>
    <td><label>Nome</label></td>
    <td><input type="text" name="nome" id="nome" value="<?php if(isset($row_msg_cont['nome'])) {echo $row_msg_cont['nome']; } ?>"  /></td>        
    </tr>

    <tr>
    <td><label>CPF</label></td>
    <td><input type="text" name="cpf" id="cpf" value="<?php if(isset($row_msg_cont['cpf'])) {echo $row_msg_cont['cpf']; } ?>"  /></td>        
    </tr>

    <tr>
    <td><label>RG</label></td>
    <td><input type="text" name="identidade" id="identidade" value="<?php if(isset($row_msg_cont['identidade'])) {echo $row_msg_cont['identidade']; } ?>"  /></td>        
    </tr>


    <tr>
    <td><label>Data de Nascimento</label></td>
    <td><input type="text" name="dataNascimento" id="dataNascimento" value="<?php if(isset($row_msg_cont['dataNascimento'])) {echo converteData($row_msg_cont['dataNascimento']); } ?>"  /></td>        
    </tr>

    <tr>
    <td><label>Data de Registro</label></td>
    <td><input type="text" name="dataRegistro" id="dataRegistro" value="<?php if(isset($row_msg_cont['dataRegistro'])) {echo converteData($row_msg_cont['dataRegistro']); } ?>"  /></td>        
    </tr>

    <tr>
    <td><label>Nome do Pai</label></td>
    <td><input type="text" name="nomePai" id="nomePai" value="<?php if(isset($row_msg_cont['nomePai'])) {echo $row_msg_cont['nomePai']; } ?>"  /></td>        
    </tr>

    <tr>
    <td><label>Nome da Mãe</label></td>
    <td><input type="text" name="nomeMae" id="nomeMae" value="<?php if(isset($row_msg_cont['nomeMae'])) {echo $row_msg_cont['nomeMae']; } ?>"  /></td>        
    </tr>

    <tr>
    <td><label>Endereço</label></td>
    <td><input type="text" name="rua" id="rua" value="<?php if(isset($row_msg_cont['rua'])) {echo $row_msg_cont['rua']; } ?>"  /></td>        
    </tr>

    <tr>
    <td><label>Número</label></td>
    <td><input type="text" name="numero" id="numero" value="<?php if(isset($row_msg_cont['numero'])) {echo $row_msg_cont['numero']; } ?>"  /></td>        
    </tr>

    <tr>
    <td><label>Complemento</label></td>
    <td><input type="text" name="complementoEndereco" id="complementoEndereco" value="<?php if(isset($row_msg_cont['complementoEndereco'])) {echo $row_msg_cont['complementoEndereco']; } ?>"  /></td>        
    </tr>

    <tr>
    <td><label>Bairro</label></td>
    <td><input type="text" name="bairro" id="bairro" value="<?php if(isset($row_msg_cont['bairro'])) {echo $row_msg_cont['bairro']; } ?>"  /></td>        
    </tr>

    <tr>
    <td><label>Município</label></td>
    <td><input type="text" name="codMunicipio" id="codMunicipio" value="<?php if(isset($row_msg_cont['codMunicipio'])) {echo getMunicipio($row_msg_cont['codMunicipio'],$pdo); } ?>"  /></td>        
    </tr>

    <tr>
    <td><label>Telefone 1</label></td>
    <td><input type="text" name="telefone" id="telefone" value="<?php if(isset($row_msg_cont['telefone'])) {echo getDdd($row_msg_cont['dddTelefone']).' - '.$row_msg_cont['telefone']; } ?>"  /></td>        
    </tr>

    <tr>
    <td><label>Telefone 2</label></td>
    <td><input type="text" name="celular" id="celular" value="<?php if(isset($row_msg_cont['celular'])) {echo getDdd($row_msg_cont['dddCelular']).' - '.$row_msg_cont['celular']; } ?>"  /></td>        
    </tr>

    <tr>
    <td><label>Estado Civil</label></td>
    <td><input type="text" name="codEstadoCivil" id="codEstadoCivil" value="<?php if(isset($row_msg_cont['codEstadoCivil'])) {echo getEstadoCivil($row_msg_cont['codEstadoCivil'],$pdo); } ?>"  /></td>        
    </tr>

    <tr>
    <td><label>Tipo Isenção</label></td>
    <td><input type="text" name="codTipoIsencao" id="codTipoIsencao" value="<?php if(isset($row_msg_cont['codTipoIsencao'])) {echo getTipoIsencao($row_msg_cont['codTipoIsencao'],$pdo); } ?>"  /></td>        
    </tr>

    
        
    
    </table>
    
    </div>
</div>

</center>


<?php
exit;

if(isset($_POST['btn-save']))
{
 // variables for input data
 

 $carteira = $_POST['carteira'];
 $nome = $_POST['nome'];
 $cpf = $_POST['cpf'];
  
 echo "<div id='titulo'>Eventos cadastrados para o CPF: {$cpf}</b></div><br>";
        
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
                echo "<td>".$value["numeroRegistro"]."</td>";    
                echo "<td>".$value["nome"]."</td>";    
                echo "<td>".$value["cpf"]."</td>";
                echo "</tr>";    
            }
                  
            
        }
  echo "</table>";
  

?>

<center>
<a href="http://www.intranet.fgtas.rs.gov.br/telemarketing2/">Página Inicial</a><br><br><br>
</center>

</body>
</html>