<?php
require_once "conexao.php";

$id = $_POST['id_curso'];
$nome = $_POST['nome_curso'];
$carga_horaria = $_POST['carga_horaria'];

$sql = "UPDATE curso SET nome_curso = ?, carga_horaria = ? WHERE id_curso = ?";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "sii", $nome, $carga_horaria, $id);

mysqli_stmt_execute($comando);

mysqli_stmt_close($comando);

header("Location: listar_curso.php");
exit();
?>