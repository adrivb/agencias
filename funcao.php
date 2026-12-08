<?php





function cpf($valor){
 $valor = trim($valor);
 $valor = str_replace(".", "", $valor);
 $valor = str_replace(",", "", $valor);
 $valor = str_replace("-", "", $valor);
 $valor = str_replace("/", "", $valor);
 return $valor;
}


function converteData($data) {
    if (strstr($data, "/")){//verifica se tem a barra /
       $d = explode ("/", $data);//tira a barra
       $rstData = "$d[2]-$d[1]-$d[0]";//separa as datas $d[2] = ano $d[1] = mes etc...
       return $rstData;
   }
   else if(strstr($data, "-")){
      $data = substr($data, 0, 10);
      $d = explode ("-", $data);
      $rstData = "$d[2]/$d[1]/$d[0]";
      return $rstData;
   }
   else{
       return '';
  }
}


function getMunicipio($municipio,$pdo) {  

    $resultado = "select nome from municipio where codigo = $municipio";
    $resultado_msg_cont = $pdo->prepare($resultado);
    $resultado_msg_cont->execute();
    $row_msg_cont = $resultado_msg_cont->fetch(PDO::FETCH_ASSOC);

    return $row_msg_cont['nome'];
}

function getEstadoCivil($codigo,$pdo) {  
        
    $resultado = "select descricao from estadocivil where codigo = $codigo";
    $resultado_msg_cont = $pdo->prepare($resultado);
    $resultado_msg_cont->execute();
    $row_msg_cont = $resultado_msg_cont->fetch(PDO::FETCH_ASSOC);

    return $row_msg_cont['descricao'];
}

function getTipoIsencao($codigo,$pdo) {          
    $resultado = "select descricao from tipoisencao where codigo = $codigo";
    $resultado_msg_cont = $pdo->prepare($resultado);
    $resultado_msg_cont->execute();
    $row_msg_cont = $resultado_msg_cont->fetch(PDO::FETCH_ASSOC);

    return $row_msg_cont['descricao'];
}

function getDdd($ddd) {  
        switch($ddd){
            case 0: 
                return  '51';
                break;
            case 1: 
                return  '53';
                break;
            case 2: 
                return  '54';
                break;
            case 3: 
                return  '55';
                break;
            
        }
    
}




?>