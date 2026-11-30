<?php
require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM matricula WHERE id_matricula = ?";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $id);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
$matricula = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($comando);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar matrícula</title>
</head>

<body>

    <h2>Editar matrícula</h2>

    <form action="salvar_edicao_matricula.php" method="POST">

        <input type="hidden" name="id_matricula"
            value="<?php echo $matricula['id_matricula']; ?>">

        Aluno: <br>
        <select name="id_aluno" required>
            <?php
            $sql = "SELECT * FROM aluno";
            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);

            $resultados = mysqli_stmt_get_result($comando);

            while ($aluno = mysqli_fetch_assoc($resultados)) {
                $id_aluno = $aluno['id_aluno'];
                $nome = $aluno['nome'];

                if ($id_aluno == $matricula['id_aluno']) {
                    echo "<option value='$id_aluno' selected>$nome</option>";
                } else {
                    echo "<option value='$id_aluno'>$nome</option>";
                }
            }
<?php
require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM matricula WHERE id_matricula = ?";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $id);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
$matricula = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($comando);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar matrícula</title>
</head>

<body>

    <h2>Editar matrícula</h2>

    <form action="salvar_edicao_matricula.php" method="POST">

        <input type="hidden" name="id_matricula"
            value="<?php echo $matricula['id_matricula']; ?>">

        Aluno: <br>
        <select name="id_aluno" required>
            <?php
            $sql = "SELECT * FROM aluno";
            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);

            $resultados = mysqli_stmt_get_result($comando);

            while ($aluno = mysqli_fetch_assoc($resultados)) {
                $id_aluno = $aluno['id_aluno'];
                $nome = $aluno['nome'];

                if ($id_aluno == $matricula['id_aluno']) {
                    echo "<option value='$id_aluno' selected>$nome</option>";
                } else {
                    echo "<option value='$id_aluno'>$nome</option>";
                }
            }

            mysqli_stmt_close($comando);
            ?>
        </select>

        <br><br>

        Curso: <br>
        <select name="id_curso" required>
            <?php
            $sql = "SELECT * FROM curso";
            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);

            $resultados = mysqli_stmt_get_result($comando);

            while ($curso = mysqli_fetch_assoc($resultados)) {
                $id_curso = $curso['id_curso'];
                $nome = $curso['nome_curso'];

                if ($id_curso == $matricula['id_curso']) {
                    echo "<option value='$id_curso' selected>$nome</option>";
                } else {
                    echo "<option value='$id_curso'>$nome</option>";
                }
            }

            mysqli_stmt_close($comando);
            ?>
        </select>

        <br><br>

        <input type="submit" value="Salvar alterações">

    </form>

</body>

</html>
            mysqli_stmt_close($comando);
            ?>
        </select>

        <br><br>

        Curso: <br>
        <select name="id_curso" required>
            <?php
            $sql = "SELECT * FROM curso";
            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);

            $resultados = mysqli_stmt_get_result($comando);

            while ($curso = mysqli_fetch_assoc($resultados)) {
                $id_curso = $curso['id_curso'];
                $nome = $curso['nome_curso'];

                if ($id_curso == $matricula['id_curso']) {
                    echo "<option value='$id_curso' selected>$nome</option>";
                } else {
                    echo "<option value='$id_curso'>$nome</option>";
                }
            }

            mysqli_stmt_close($comando);
            ?>
        </select>

        <br><br>

        <input type="submit" value="Salvar alterações">

    </form>

</body>

</html>