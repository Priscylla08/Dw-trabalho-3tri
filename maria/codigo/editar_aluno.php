<?php
session_start();

if (!isset($_SESSION['aluno_id'])) {
    header("Location: index.php");
    exit();
}
?>
<?php
require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM aluno WHERE id_aluno = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "i", $id);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$aluno = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($comando);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar aluno</title>
</head>
<body>

    <h2>Editar aluno</h2>

    <form action="salvar_edicao_aluno.php" method="POST" enctype="multipart/form-data">

    <input type="hidden" name="id_aluno" value="<?php echo $aluno['id_aluno']; ?>">

        Nome: <br>
        <input type="text" name="nome" value="<?php echo $aluno['nome']; ?>" required>
        <br><br>

        E-mail: <br>
        <input type="email" name="email" value="<?php echo $aluno['email']; ?>" required>
        <br><br>

        Data de nascimento: <br>
        <input type="date" name="data_nascimento" value="<?php echo $aluno['data_nascimento']; ?>">
        <br><br>

        Foto atual: <br>
        <img src="foto_aluno/<?php echo $aluno['foto_aluno']; ?>" width="100">
        <br><br>

        Nova foto: <br>
        <input type="file" name="foto_aluno">
        <br><br>

        Senha: <br>
        <input type="password" name="senha" placeholder="Digite uma nova senha">
        <br><br>

        <input type="submit" value="Salvar alterações">

    </form>

</body>
</html>