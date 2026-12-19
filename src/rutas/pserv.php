<?php

use \Psr\Http\Message\ServerRequestInterface as Request;
use \Psr\Http\Message\ResponseInterface as Response;

$app = new \Slim\App;

header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Allow: GET, POST, OPTIONS, PUT, DELETE");


/*
$method = $_SERVER['REQUEST_METHOD'];
if($method == "OPTIONS") {    die();  }
*/

session_start();
$_SESSION['uid']='1';
$session_uid=$_SESSION['uid'];




$app->get('/api/cargos', function(Request $request, Response $response)
{
    $token = trim($request->getParam('token'));
        $d0 = new db();
        $d0 = $d0->apiKey(1);
        if($token==$d0)
          {   
                  $sql = "SELECT T1.id AS ID , T1.nombre AS NOMBRE FROM cargo AS T1 ";
            try
               {
                  $db = new db();
                  $db = $db->conectDB();
                  $resultado = $db->query($sql);

                  if($resultado->rowCount() > 0)
                     {
                       $clientes = $resultado->fetchAll(PDO::FETCH_OBJ);      
                       echo json_encode($clientes);
                     }
                  else {  echo json_encode("No existen CARGOS en la BBDD.");      }
                  $resultado = null;
                  $db = null;
               } catch(PDOException $e){  echo '{"error" : {"text":'.$e->getMessage().'}';  }
            }
        else {  echo json_encode("No tiene Autorizacion");      }
}); 


$app->get('/api/cargos/{id}', function(Request $request, Response $response)
{
       
             $p_id = $request->getAttribute('id');
             $sql = "SELECT  T1.id as ID, T1.nombre as NOMBRE FROM cargo as T1
                      WHERE T1.id= $p_id";
              try
                 {
                    $db = new db();
                    $db = $db->conectDB();

                    $resultado = $db->query($sql);
                    if ($resultado->rowCount() > 0)
                      {
                        $cliente = $resultado->fetchAll(PDO::FETCH_OBJ);
                        echo json_encode($cliente);
                      }
                    else 
                       {   echo json_encode("No existen datos en la BBDD con este ID.");   }

                    $resultado = null;
                    $db = null;
                 }catch(PDOException $e){   echo '{"error" : {"text":'.$e->getMessage().'}';  }
              
 
});

$app->post('/api/cargos/nuevo', function(Request $request, Response $response)
{
       
               $w_nombre       = $request->getParam('nombre');
               
               $sql = "INSERT INTO cargo(nombre) VALUES(:p_1)";
           try
             {
              $db = new db();
              $db = $db->conectDB();
              $resultado = $db->prepare($sql);

              $resultado->bindParam(':p_1', $w_nombre);
              

              $resultado->execute();
              echo json_encode("Nuevo cargo guardado.");  

              $resultado = null;
              $db = null;
             }
            catch(PDOException $e)
                 {   echo '{"error" : {"text":'.$e->getMessage().'}';  }


});

$app->post('/api/login/autenticar', function(Request $request, Response $response)
{    
            $d0 = new db();
            $d0 = $d0->apiKey(1);
            $arr = array('token' => $d0);
            //---------------------------------------------------------
            $w_login  = $request->getParam('login');
            $w_clave  = $request->getParam('clave'); 
            //---------------------------------------------------------	   
 
            $sql = "SELECT token as token FROM usuario WHERE estado=1 AND login=:p_1 AND clave=:p_2";
            try
               {
                 $password = md5($w_clave);
                 $db  = new db();
                 $db  = $db->conectDB();                
                 $dataQuery=$db->prepare($sql);
                 $dataQuery->bindParam(':p_1', $w_login ,PDO::PARAM_STR);
                 $dataQuery->bindParam(':p_2', $password,PDO::PARAM_STR);             

                 $dataQuery->execute();

                 $count=$dataQuery->rowCount();
                 $data=$dataQuery->fetchAll(PDO::FETCH_OBJ);

                 if($count>0) {  echo '[{"token":"'. $d0.'"}'.']';    }
                 else         {  echo '[{"token":""}'.']';            } 

                 $resultado = null;
                 $db = null;
               }
            catch(PDOException $e){   echo '{"error" : {"text":'.$e->getMessage().'}';  }
});



// PUT Modificar cliente 

$app->put('/api/cargo/modificar/{id}', function(Request $request, Response $response)
{
   
        $w_id_cl           = $request->getAttribute('id');
        $w_nombre          = $request->getParam('NOMBRE');
        $w_observacion  = $request->getParam( 'OBSERVACION');

        $sql = "UPDATE cargo SET                
                nombre = :p_nombre, observacion= :p_observacion              
                WHERE id        = $w_id_cl";     

  try
     {
      $db = new db();
      $db = $db->conectDB();
      $resultado = $db->prepare($sql);

      $resultado->bindParam(':p_nombre',$w_nombre);    
      $resultado->bindParam(':p_observacion',$w_observacion);

      $resultado->execute();
      echo json_encode("Cliente modificado.");  

      $resultado = null;
      $db = null;
     }
     catch(PDOException $e) {  echo '{"error" : {"text":'.$e->getMessage().'}';   }


});


// DELETE borar cliente 
$app->delete('/api/cargos/delete/{id}', function(Request $request, Response $response){
   $id_cliente = $request->getAttribute('id');
   $sql = "DELETE FROM cargo WHERE id = $id_cliente";
     
  try{
    $db = new db();
    $db = $db->conectDB();
    $resultado = $db->prepare($sql);
     $resultado->execute();

    if ($resultado->rowCount() > 0) {
      echo json_encode("cargo eliminado.");  
    }else {
      echo json_encode("No existe cargo con este ID.");
    }

    $resultado = null;
    $db = null;
  }catch(PDOException $e){
    echo '{"error" : {"text":'.$e->getMessage().'}';
  }
});

?>