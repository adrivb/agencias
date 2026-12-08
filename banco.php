<?php
echo 'teste2';
$banco = "intranetfgtas";
$usuario = "intranetfgtas";
$senha = "SENHA";
$hostname = "localhost";
$conn = mysqli_connect($hostname,$usuario,$senha); 
mysqli_close();
phpinfo(); 
?>
