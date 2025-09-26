<?php

class ContaDAO{

    private $conexao;

    public function __construct(){
        $dsn = "mysql:
        host=localhost:3306;
        dbname=mvcconta";

        $username = "root";
        $password = "";

        $this->conexao = new PDO($dsn, $username, $password);
    }

    public function insert(ContaModel $model){
        $sql = "INSERT INTO conta (nome,data_nascimento,email,senha) VALUES (?, ?, ?, ?) ";

        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(1, $model->nome);
        $stmt->bindValue(2, $model->data_nascimento);
        $stmt->bindValue(3, $model->email);
        $stmt->bindValue(4, $model->senha);

        $stmt->execute();
    }

    public function update(ContaModel $model) {
        $sql = 'UPDATE conta 
        SET nome=?, data_nascimento=?, email=?, senha=? WHERE id=? ';

        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(1, $model->nome);
        $stmt->bindValue(2, $model->data_nascimento);
        $stmt->bindValue(3, $model->email);
        $stmt->bindValue(4, $model->senha);
        $stmt->bindValue(5, $model->id);

        $stmt->execute();
    }

    public function select(){
        $sql = 'SELECT * FROM conta ';
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_CLASS, 'ContaModel');
    }

    public function selectById(int $id){
        include_once 'Model/ContaModel.php'; //Puxa modelo para poder retornar como objeto modelo.

        $sql = 'SELECT * FROM conta WHERE id = ? ';
        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(1, $id);

        $stmt->execute();

        return $stmt->fetchObject('ContaModel'); // Retorna a busca como um objeto.;

    }
}



?>