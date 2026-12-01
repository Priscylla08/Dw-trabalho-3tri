<?php
require_once "conexao.php";

if (!isset($_POST['id_aluno'])) {
    die("Erro: ID do aluno não foi enviado!");
}

$id = $_POST['id_aluno'];

$nome = $_POST['nome'];
$email = $_POST['email'];
$data_nascimento = $_POST['data_nascimento'];
$senha = $_POST['senha'];

if (isset($_FILES['foto_aluno']) && $_FILES['foto_aluno']['error'] == 1) {
    
    $foto_aluno = $_FILES['foto_aluno']['name'];
    $temporario = $_FILES['foto_aluno']['tmp_name'];

    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

    $foto_aluno = uniqid() . "." . $extensao;

    $caminho_destino = "foto_aluno/" . $foto_aluno;

    move_uploaded_file($temporario, $caminho_destino);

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
