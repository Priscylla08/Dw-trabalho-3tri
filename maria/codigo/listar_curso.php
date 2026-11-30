<?php
session_start();

if (!isset($_SESSION['aluno_id'])) {
    header("Location: index.php");
    exit();
}
?>
<?php
require_once "conexao.php";

$sql = "SELECT * FROM curso";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_execute($comando);

$resultados = mysqli_stmt_get_result($comando);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar cursos</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Cursos cadastrados</h2>

    <table border="1">

        <tr>

            <th>ID</th>
            <th>Nome do curso</th>
            <th>Carga horária</th>
            
        </tr>

        <?php
        while ($curso = mysqli_fetch_assoc($resultados)) {

            $id = $curso['id_curso'];
            $nome = $curso['nome_curso'];
            $carga_horaria = $curso['carga_horaria'];

            echo "<tr>";
            echo "<td>$id</td>";
            echo "<td>$nome</td>";
            echo "<td>$carga_horaria horas</td>";
            echo "<td><a href='editar_curso.php?id=$id'>Editar</a></td>";
            echo "</tr>";
        }

        mysqli_stmt_close($comando);
        ?>

    </table>

    <br>

    <a href="home.php">Voltar</a>

</body>
</html>
