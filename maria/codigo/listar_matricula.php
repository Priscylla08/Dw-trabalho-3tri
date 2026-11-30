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
    <title>Lista de matrículas</title>
</head>
<body>

    <h2>Lista de matrículas</h2>

    <div class="matriculas">

        <?php
        require_once "conexao.php";

        $sql = "SELECT matricula.id_matricula, matricula.data_matricula, aluno.nome, curso.nome_curso FROM matricula INNER JOIN aluno ON matricula.id_aluno = aluno.id_aluno INNER JOIN curso ON matricula.id_curso = curso.id_curso";

        $comando = mysqli_prepare($conexao, $sql);

        mysqli_stmt_execute($comando);

        $resultado = mysqli_stmt_get_result($comando);

        while ($matricula = mysqli_fetch_array($resultado)) {

            $id = $matricula['id_matricula'];
            $data = $matricula['data_matricula'];
            $aluno = $matricula['nome'];
            $curso = $matricula['nome_curso'];

            echo "<div class='matricula'>";
            echo "ID da matrícula: $id <br>";
            echo "Aluno: $aluno <br>";
            echo "Curso: $curso <br>";
            echo "Data da matrícula: $data <br>";
            echo "<a href='editar_matricula.php?id=$id'>Editar</a>";
            echo "<hr>";
            echo "</div>";
        }

        mysqli_stmt_close($comando);
        ?>

    </div>

</body>
</html>