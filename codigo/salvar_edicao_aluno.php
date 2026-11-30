<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$data_nascimento = $_POST['data_nascimento'];

if ($_FILES['foto_aluno']['name'] != "") {

    $foto_aluno = $_FILES['foto_aluno']['name'];
    $temporario = $_FILES['foto_aluno']['tmp_name'];

    move_uploaded_file($temporario, "foto_aluno/" . $foto_aluno);

    $sql = "UPDATE aluno SET nome = ?, email = ?, data_nascimento = ?, foto_aluno = ? WHERE id_aluno = ?";

    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($comando, "ssssi", $nome, $email, $data_nascimento, $foto_aluno, $id);

} else {

    $sql = "UPDATE aluno SET nome = ?, email = ?, data_nascimento = ? WHERE id_aluno = ?";

    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($comando, "sssi", $nome, $email, $data_nascimento, $id);

}

mysqli_stmt_execute($comando);

mysqli_stmt_close($comando);

header("Location: listar_aluno.php");
exit();
?>
