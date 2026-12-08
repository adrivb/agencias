<?
echo 'novo teste';exit;
$banco = "intranetfgtas";
$usuario = "intranetfgtas";
$senha = "SENHA";
$hostname = "localhost";
$conn = mysqli_connect($hostname,$usuario,$senha); mysqli_select_db($banco) or die( "Não foi possível conectar ao banco MySQL");
if (!$conn) {echo "Não foi possível conectar ao banco MySQL.
"; exit;}
else {echo "Parabéns!! A conexão ao banco de dados ocorreu normalmente!.
";}
mysql_close();
?>