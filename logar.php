<?php
session_start();
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email = trim($_POST["email"]);
    $senha = trim($_POST["senha"]);

    if (empty($email) || empty($senha)) {
        header("Location: index.php?erro=1");
        exit();
    }

    $email = mysqli_real_escape_string($conexao, $email);
    $senha = mysqli_real_escape_string($conexao, $senha);

    $sql = "SELECT id, nome, email, perfil FROM usuarios WHERE email = '$email' AND senha = '$senha' LIMIT 1";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) == 1) {
 
        $usuario = mysqli_fetch_assoc($resultado);

        $_SESSION["usuario_id"] = $usuario["id"];
        $_SESSION["usuario_nome"] = $usuario["nome"];
        $_SESSION["usuario_email"] = $usuario["email"];
        $_SESSION["usuario_perfil"] = $usuario["perfil"];

        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: index.php?erro=1");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>