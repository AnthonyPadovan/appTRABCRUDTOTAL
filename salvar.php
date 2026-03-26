<?php 
require_once("conexao.php");
$tabela = 'livros';

$postjson = json_decode(file_get_contents('php://input'), true);

$titulo = @$postjson['titulo'];
$autor = @$postjson['autor'];
$editora = @$postjson['editora'];

$res = $pdo->prepare("INSERT INTO $tabela SET titulo = :titulo, autor = :autor, editora = :editora");	


$res->bindValue(":titulo", "$titulo");
$res->bindValue(":autor", "$autor");
$res->bindValue(":editora", "$editora");

$res->execute();

$result = json_encode(array('mensagem'=>'Salvo com sucesso!', 'sucesso'=>true));

echo $result;

?>