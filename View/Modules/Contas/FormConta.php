<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar cadastro de conta</title>
</head>
<body style="
    display: flex;
    flex-direction: row;
    justify-content: center; 
    align-items: center;     
    height: 100vh;           
    margin: 0;               
">
    
    <form method="post" action="/conta/form/save" style="display:flex; flex-direction:column;"> <!--conta/form/save!-->

    <fieldset style="display:flex; flex-direction: column; width:50vh; gap: 3px;"><legend>Formulário de cadastro de conta</legend>

        <input type="hidden" name="id" id="id" value='<?=$model->id?>'>

        <label for="nome">Nome</label>
        <input type="text" name="nome" id="nome" value='<?=$model->nome?>'>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" value='<?=$model->email?>'>

        <label for="senha">Senha</label>
        <input type="text" name="senha" id="senha" value='<?=$model->senha?>'>

        <label for="data">Data</label>
        <input type="date" name="data_nascimento" id="data_nascimento" value='<?=$model->data_nascimento?>'>


        <div style="display:flex; flex-direction:row; justify-content:center; align-items: stretch;">
            <a href="/" style=" text-align:center; margin:30px; padding-left: 15px; padding-right: 15px; padding-top: 10px; padding-bottom: 10px; border: solid 1px black; text-decoration:none; font-weight:bold; color:black;">Voltar</a>    
            <button type="submit" style="text-align:center; margin:30px; padding-left: 15px; padding-right: 15px; padding-top: 10px; padding-bottom: 10px; border: solid 1px black; text-decoration:none; font-weight:bold; color:black; background-color:white;">Enviar</button>
        </div>
    
    </fieldset>

    </form>

</body>
</html>


<?php

?>