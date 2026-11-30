<?php
session_start();

if (!isset($_SESSION['aluno_id'])) {
    header("Location: index.php");
    exit();
}
?>
<?php
require_once("conexao.php");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Matrícula</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>

    <form action="salvar_matricula.php" method="POST">

        <div>
            <p>Aluno</p>

            <select name="id_aluno" required>

                <?php
                $sql = "SELECT * FROM aluno";
                $comando = mysqli_prepare($conexao, $sql);

                mysqli_stmt_execute($comando);

                $resultados = mysqli_stmt_get_result($comando);

                while ($aluno = mysqli_fetch_assoc($resultados)) {

                    $id = $aluno['id_aluno'];
                    $nome = $aluno['nome'];

                    echo "<option value='$id'>$nome</option>";
                }

                mysqli_stmt_close($comando);
                ?>

            </select>
        </div>

        <div>
            <p>Curso</p>

            <select name="id_curso" required>

                <?php
                $sql = "SELECT * FROM curso";
                $comando = mysqli_prepare($conexao, $sql);

                mysqli_stmt_execute($comando);

                $resultados = mysqli_stmt_get_result($comando);

                while ($curso = mysqli_fetch_assoc($resultados)) {

                    $id = $curso['id_curso'];
                    $nome = $curso['nome_curso'];

                    echo "<option value='$id'>$nome</option>";
                }

                mysqli_stmt_close($comando);
                ?>

            </select>
        </div>

        <div>
            <p>Data da matrícula</p>
            <input type="date" name="data_matricula" required>
        </div>

        <br>

        <input type="submit" value="Salvar">

    </form>

</body>
</html>