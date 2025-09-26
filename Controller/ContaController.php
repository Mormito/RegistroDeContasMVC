<?php 

class ContaController{

    public static function index(){
        include 'Model/ContaModel.php';
        $model = new ContaModel();
        $model->getAllRows();

        include 'View/Modules/Contas/ListaConta.php';
    }

    public static function form(){
        include 'Model/ContaModel.php';

        $model = new ContaModel();

        if(isset($_GET['id'])){
            $model = $model->getById((int)$_GET['id']);
        }

        include 'View/Modules/Contas/FormConta.php';
    }

    public static function save(){
        include 'Model/ContaModel.php'; //Inclui modelo

        $model = new ContaModel(); //Instancia o modelo

        //Passa os valores para as variaveis
        $model->id = $_POST['id'];
        $model->nome = $_POST['nome']; 
        $model->data_nascimento = $_POST['data_nascimento'];
        $model->email = $_POST['email'];
        $model->senha = $_POST['senha'];
        //Ativa a função de salvar
        $model->save();

        // Redireciona
        header('Location: /');
    }

    
}

?>