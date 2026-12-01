<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastro aluno</title>
      <link rel="stylesheet" href="style.css">
</head>
<body>

<form action="salvar_edicao_aluno.php" method="POST" enctype="multipart/form-data">
    
        Nome do aluno: <br>
        <input type="text" name="nome"><br><br>
        
        E-mail: <br>
        <input type="email" name="email"><br><br>
        
        Senha: <br>
        <input type="password_hash" name="senha"><br><br>

        Data de nascimento: <br>
        <input type="date" name="data_nascimento"><br><br>

        CPF: <br>
        <input type="text" name="cpf"><br><br>

        Foto do aluno: <br>
        <input type="file" name="foto_aluno"><br><br>

        <input type="submit" value="Salvar">
            
    <input type="hidden" name="id_aluno" value="<?php echo $aluno['id_aluno'];?>">
   
       </form>
       <a href="index.php"> já tenho cadastro.</a>
</body>
</html>