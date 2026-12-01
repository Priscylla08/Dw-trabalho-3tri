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
     <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Lista de alunos</h2>

     <form method="GET" action="listar_aluno.php">
    <input type="text" name="busca" placeholder="Pesquisar aluno pelo nome..."
    value="<?php echo isset($_GET['busca']) ? htmlspecialchars($_GET['busca']) : ''; ?>">

    <input type="submit" value="Pesquisar">
    <a href="listar_aluno.php">Limpar</a>
    </form>

    <br>

    <div class="alunos">

        <?php
        require_once "conexao.php";

        $busca = isset($_GET['busca']) ? $_GET['busca'] : '';

        $sql = "SELECT * FROM aluno WHERE nome LIKE ?";

        $comando = mysqli_prepare($conexao, $sql);

        $busca_nome = "%" . $busca . "%";

        mysqli_stmt_bind_param($comando, "s", $busca_nome);
 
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