<?php
require_once "conexao.php";

$id = $_POST['id_matricula'];
$id_aluno = $_POST['id_aluno'];
$id_curso = $_POST['id_curso'];

$sql = "UPDATE matricula SET id_aluno = ?, id_curso = ? WHERE id_matricula = ?";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "iii", $id_aluno, $id_curso, $id);

mysqli_stmt_execute($comando);
mysqli_stmt_close($comando);

header("Location: listar_matricula.php");
exit();
?>
