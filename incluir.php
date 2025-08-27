<html>
<head> <title>Inclusão Registros</title></head>
<body>
<h2 align="center">Inclusão de Pacientes</h2><hr>
<?php
require_once("conecta.php");
?>
<form name="frmIncluir" method="POST" action="insere.php">
Nome :<input type="text" name="txtNome" size="30"><br>
CPF :<input type="text" name="txtCPF" size="10"><br>
Telefone :<input type="text" name="txtTelefone" size="10"><br>

<input type="submit" name ="submit" value="Incluir">
</form>
</body>
</html>
