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
    <title>Lista de alunos</title>

    <style>
        .alunos {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .aluno {
            width: 250px;
            padding: 15px;
            border: 1px solid;
            border-color: #ccc;
            border-radius: 10px;
            text-align: center;
        }

        .aluno img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <h2>Lista de alunos</h2>

    <div class="alunos">

        <?php
        require_once "conexao.php";

        $sql = "SELECT * FROM aluno";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $alunos = mysqli_stmt_get_result($comando);

        while ($aluno = mysqli_fetch_array($alunos)) {

            $idaluno = $aluno['id_aluno'];
            $nome = $aluno['nome'];
            $email = $aluno['email'];
            $data_nascimento = $aluno['data_nascimento'];
            $foto_aluno = $aluno['foto_aluno'];

            echo "<div class='aluno'>";

            echo "<img src='foto_aluno/$foto_aluno' alt='Foto do aluno'>";;

            echo "<h3>$nome</h3>";
            echo "ID: $idaluno <br>";
            echo "E-mail: $email <br>";
            echo "Data de nascimento: $data_nascimento <br>";

            echo "<a href='editar_aluno.php?id=$idaluno'>Editar</a>";

            echo "</div>";
        }

        mysqli_stmt_close($comando);
        ?>

    </div>

</body>
</html>