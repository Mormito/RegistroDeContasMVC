<?php

class ContaModel{
    public $id, $nome, $data_nascimento, $email, $senha;
    public $rows;
    
    public function save() {  //Passar dados para a camada DAO
        include 'DAO/ContaDAO.php';

        $dao = new ContaDAO();
        
        //$this->senha = password_hash((string)$this->senha, PASSWORD_DEFAULT); ->> Pega a senha do Objeto, converte para um hash, e salva no lugar da senha original
        
        if(empty($this->id)){ //Se não existir, insere novo dado, se existir, atualiza dado ja existente.
            $dao->insert($this);
        } else { 
            $dao->update($this);
        }
        
    }

        public function getAllRows(){
            include 'DAO/ContaDAO.php';

            $dao = new ContaDAO();
            
            $this->rows = $dao->select();
        }

        
        public function getById(int $id){
            include 'DAO/ContaDAO.php';

            $dao = new ContaDAO();

            $obj = $dao->selectById($id);

            if($obj != False){
                return $obj;
            } else {
                return new ContaModel();
            }

        }
}
?>