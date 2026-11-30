<?php
require_once "conexao.php";

$id_aluno = $_POST['id_aluno'];
$id_curso = $_POST['id_curso'];
$data_matricula = $_POST['data_matricula'];

$sql = "INSERT INTO matricula (id_aluno, id_curso, data_matricula) VALUES (?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "iis", $id_aluno, $id_curso, $data_matricula);

mysqli_stmt_execute($comando);

mysqli_stmt_close($comando);

header("Location: home.php");
exit();
?>