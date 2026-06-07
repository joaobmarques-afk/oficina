<?php
require_once "../sessao.php";
require_once "../conexao.php";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = mysqli_real_escape_string($conexao, $_GET['id']);
    mysqli_query($conexao, "DELETE FROM ordens_servico WHERE id = '$id'");
}

header("Location: listar.php");
exit();
?>