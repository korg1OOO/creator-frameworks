<?php
require_once("../model/conexao.php");
class CidadeDao {
    private $con;
    public function __construct(){
       $this->con=(new Conexao())->conectar();
    }
function inserir($obj) {
    $sql = "INSERT INTO cidade (id, nome, habitantes, idestado) VALUES (?, ?, ?, ?)";
    $stmt = $this->con->prepare($sql);
    $id=$obj->getId();
$nome=$obj->getNome();
$habitantes=$obj->getHabitantes();
$idestado=$obj->getIdestado();

    $stmt->execute([$id,$nome,$habitantes,$idestado]);
}
function listaGeral(){
    $sql = "select * from cidade";
    $query = $this->con->query($sql);
    $dados = $query->fetchAll(PDO::FETCH_ASSOC);
    return $dados;
}
function buscaPorId($id){
    $sql = "select * from cidade where id=$id";
    $query = $this->con->query($sql);
    $dados = $query->fetch(PDO::FETCH_ASSOC);
    return $dados;
}
function excluir($id){
    $sql = "delete from cidade where id=$id";
    $query = $this->con->query($sql);
    header("Location:../view/listaCidade.php");
}
function alterar($obj, $id) {
    $sql = "UPDATE cidade SET id=?, nome=?, habitantes=?, idestado=? WHERE id=?";
    $stmt = $this->con->prepare($sql);
    $id=$obj->getId();
$nome=$obj->getNome();
$habitantes=$obj->getHabitantes();
$idestado=$obj->getIdestado();

    $stmt->execute([$id,$nome,$habitantes,$idestado, $id]);
    header("Location:../view/listaCidade.php");
}
}
?>