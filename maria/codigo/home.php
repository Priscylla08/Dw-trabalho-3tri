<?php
session_start();

if (!isset($_SESSION['aluno_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    

    <div>

        <h1>Cadastros</h1>

        <div>

            <a href="form_curso.php">Cadastrar curso</a>

        </div>

        <div>

            <a href="form_matricula.php">Cadastrar matrícula</a>
    
        </div>

    </div>

        <div>
        
        <h1>listagens</h1>
    
        <div>

            <a href="listar_aluno.php">Listar alunos </a>

        </div>

        <div>

            <a href="listar_curso.php">Listar cursos</a>

        </div>

        <div>

            <a href="listar_matricula.php">Listar matrículas</a>
    
        </div>

    </div>


</body>

</html>