<?php
require_once "conexao.php";

$carga_horaria = $_POST['carga_horaria'];

$sql = "INSERT INTO curso (nome_curso, carga_horaria) VALUES (?, ?)";

$comando = mysqli_prepare($conexao, $sql);

if (isset($_POST['informatica'])) {
    $curso = $_POST['informatica'];
    mysqli_stmt_bind_param($comando, "si", $curso, $carga_horaria);
    mysqli_stmt_execute($comando);
    
}

if (isset($_POST['meio_ambiente'])) {
    $curso = $_POST['meio_ambiente'];
    mysqli_stmt_bind_param($comando, "si", $curso, $carga_horaria);
    mysqli_stmt_execute($comando);

}

if (isset($_POST['agropecuaria'])) {
    $curso = $_POST['agropecuaria'];
    mysqli_stmt_bind_param($comando, "si", $curso, $carga_horaria);
    mysqli_stmt_execute($comando);

}

mysqli_stmt_close($comando);


header("Location: home.php");
exit();
?>