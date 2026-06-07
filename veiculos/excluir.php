<?php
require_once "../sessao.php";
require_once "../conexao.php";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    $id = mysqli_real_escape_string($conexao, $_GET['id']);

    $sql = "DELETE FROM veiculos WHERE id = '$id'";
    mysqli_query($conexao, $sql);
}

header("Location: listar.php");
exit();
?>