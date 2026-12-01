<?php
require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM curso WHERE id_curso = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $id);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$curso = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($comando);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar curso</title>
</head>
<body>

    <h2>Editar curso</h2>

    <form action="salvar_edicao_curso.php" method="POST">
        
         id_curso: <br>
        
        <input type="hidden" name="id_curso" value="<?php echo $id; ?>">


        Nome do curso: <br>

        <input type="text" name="nome_curso" value="<?php echo $curso['nome_curso']; ?>" required>

        <br><br>

        Carga horária: <br>

        <input type="number" name="carga_horaria" min="1" value="<?php echo $curso['carga_horaria']; ?>" required>

        <br><br>

        <input type="submit" value="Salvar alterações">

    </form>

</body>
</html>