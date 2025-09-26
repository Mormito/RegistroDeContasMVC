<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de pessoas</title>
    <style>
        div{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            align-content: center;
        }

        th, td{
            text-align: center;
            padding-left: 15px;
            padding-right: 15px;
            padding-top: 10px;
            padding-bottom: 10px;

            border: solid 1px black;
        }
        
    </style>
</head>
<body>


    <div style="height: 90vh;">

        <div>
            <a href="/conta/form" style="margin:30px; padding-left: 15px; padding-right: 15px; padding-top: 10px; padding-bottom: 10px; border: solid 1px black; text-decoration:none; font-weight:bold; color:black;">Adicione um novo usuário</a>    
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Senha</th>
                <th>Data de Nascimento</th>
                <th style="border:none;"></th>
                <th style="border:none;"></th>
            </tr>

            <?php foreach($model->rows as $item): ?>
            <tr>
                <td><?=$item->id?></td>
                <td><?=$item->nome?></td>
                <td><?=$item->email?></td>
                <td><?=$item->senha?></td>
                <td><?=$item->data_nascimento?></td>
                <td><a href='/conta/form?id=<?=$item->id?>'>Atualizar</a></td>
                <td><a href='/conta/delete?id=<?=$item->id?>' style="color:red;">Excluir</a></td>

            </tr>    
            <?php endforeach ?>

            <?php if(count($model->rows) == 0): ?>
                <tr>
                    <td colspan="5">Nenhum registro encontrado.</td>
                </tr>

            <?php endif ?>
            
        </table>
    </div>
</body>
</html>