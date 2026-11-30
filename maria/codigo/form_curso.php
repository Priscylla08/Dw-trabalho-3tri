<?php
session_start();

if (!isset($_SESSION['aluno_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de cursos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <form action="salvar_curso.php" method="POST">

        Nome do curso: <br>

        <input type="checkbox" name="informatica" value="Informática"> Informática
        <br>

        <input type="checkbox" name="meio_ambiente" value="Meio Ambiente"> Meio Ambiente
        <br>

        <input type="checkbox" name="agropecuaria" value="Agropecuária"> Agropecuária
        <br><br>

        Carga horária: <br>
        <input type="number" name="carga_horaria" min="1" required>
        <br><br>

        <input type="submit" value="Salvar">

    </form>

</body>
</html>
