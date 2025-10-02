<?php
require_once("../model/estado.php");
require_once("../dao/estadoDao.php");
class EstadoControl {
    private $estado;
    private $acao;
    private $dao;
    public function __construct(){
       $this->estado=new Estado();
      $this->dao=new EstadoDao();
      $this->acao=$_GET["a"];
      $this->verificaAcao(); 
    }
    function verificaAcao(){
       switch($this->acao){
          case 1:
            $this->inserir();
          break;
          case 2:
            $this->excluir();
          break;
          case 3:
            $this->alterar();
          break;
       }
    }
  
    function inserir(){
        $this->estado->setId($_POST['id']);
		$this->estado->setNome($_POST['nome']);
		$this->estado->setSigla($_POST['sigla']);
		
        $this->dao->inserir($this->estado);
    }
    function excluir(){
        $this->dao->excluir($_REQUEST['id']);
    }
    function alterar(){
        $this->estado->setId($_POST['id']);
		$this->estado->setNome($_POST['nome']);
		$this->estado->setSigla($_POST['sigla']);
		
        $this->dao->alterar($this->estado, $_REQUEST['id']);
    }
    function buscarId(Estado $estado){}
    function buscaTodos(){}

}
new EstadoControl();
?>