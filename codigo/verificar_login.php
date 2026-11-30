<?php
session_start();

require_once "conexao.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM aluno WHERE email = ? AND senha = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "ss", $email, $senha);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

if (mysqli_num_rows($resultado) > 0) {

    $aluno = mysqli_fetch_assoc($resultado);

    $_SESSION['aluno_id'] = $aluno['id_aluno'];
    $_SESSION['aluno_nome'] = $aluno['nome'];
    $_SESSION['aluno_email'] = $aluno['email'];
    $_SESSION['aluno_senha'] = $aluno['senha'];

    header("Location: home.php");

} else {

    header("Location: index.php");

}

exit();
?>
