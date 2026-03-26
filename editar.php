<?php 

include_once('conexao.php');

$postjson = json_decode(file_get_contents("php://input"), true);

 $query = $pdo->prepare("UPDATE livros SET titulo = :titulo, autor = :autor, editora = :editora WHERE id = :id ");
  
       $query->bindValue(":titulo", $postjson['titulo']);
       $query->bindValue(":autor", $postjson['autor']);
       $query->bindValue(":editora", $postjson['editora']);
       $query->bindValue(":id", $postjson['id']);
      
       $query->execute();
  
             
  
      if($query){
        $result = json_encode(array('success'=>true));
  
        }else{
        $result = json_encode(array('success'=>false));
    
        }
     echo $result;


?>