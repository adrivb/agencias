<?php 
    session_start();
    
    const host = 'localhost';
    const dbname = 'intranetfgtas';
    const user = 'intranetfgtas';
    const senha = 'SENHA';
    
/*
    const host = 'localhost';
    const dbname = 'artesao';
    const user = 'root';
    const senha = 'root';
*/
    try {
        $pdo = new PDO('mysql:host='.host.';dbname='.dbname.'', user, senha, array(PDO::MYSQL_ATTR_INIT_COMMAND =>  "SET NAMES 'UTF8'"));
        //$pdo = new PDO('mysql:host=localhost;dbname=artesao', "root","root");
		$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //Vai mostrar erros caso exista.
    }catch (Exception $e) { /*Pegue a exception e coloque na variável $e */
        echo $e.'<br><br>Erro detalhado (var_dump): <br>';
        var_dump ($e);
    } 



/*
//$host = "localhost";
$host = "localhost";
//$user = "intranetfgtas";
$user = "root";
$password = "root";
$datbase = "artesao";
//$host = localhost;
//$user = root;
//$password = root;

mysql_connect($host,$user,$password);
mysql_select_db($datbase);


mysql_connect($host,$user,$password);
mysql_select_db($datbase);
mysql_query("SET NAMES 'utf8'");
mysql_query('SET character_set_connection=utf8');
mysql_query('SET character_set_client=utf8');
mysql_query('SET character_set_results=utf8');



  <?php
$host = "localhost";
$user = "intranetfgtas";
$password = "SENHA";
$datbase = "intranetfgtas";
mysql_connect($host,$user,$password);
mysql_select_db($datbase);
?>
 * 
 */

?>