<?php
require_once("conecta.php");

$nome = mysqli_real_escape_string($conexao, $_POST["txtNome"]);

$cpf = mysqli_real_escape_string($conexao, $_POST["txtCPF"]);
$telefone = mysqli_real_escape_string($conexao, $_POST["txtTelefone"]);

$sql = "INSERT INTO tbl_paciente (pac_nome, pac_cpf, pac_telefone) VALUES ('$nome', '$cpf', '$telefone')";
$res2 = mysqli_query($conexao, $sql);

if ($res2) {
    echo "<p align='center'>Paciente incluído com sucesso!</p>";
} else {
    $erro = mysqli_error($conexao);
    echo "<p align='center'>Erro: $erro</p>";
}

mysqli_close($conexao);
?>

<p align="center"><a href="menu.php">Voltar</a></p>
</body>
</html>
