<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$data_nascimento = $_POST['data_nascimento'];

$novo_nome = "";

if (isset($_FILES['foto_aluno']) && $_FILES['foto_aluno']['error'] == 1) {

    $nome_arquivo = $_FILES['foto_aluno']['name'];
    $caminho_temporario = $_FILES['foto_aluno']['tmp_name'];

    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

    $novo_nome = uniqid() . "." . $extensao;

    $caminho_destino = "foto_aluno/" . $novo_nome;

    move_uploaded_file($caminho_temporario, $caminho_destino);
}

$sql = "INSERT INTO aluno (nome, email, senha, data_nascimento, foto_aluno) VALUES (?, ?, ?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "sssss", $nome, $email, $senha, $data_nascimento, $novo_nome);

mysqli_stmt_execute($comando);

header("Location: index.php");

?>