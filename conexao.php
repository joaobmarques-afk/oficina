    <?php
$host = "localhost"; 
$usuario = "root"; 
$senha = ""; 
$banco = "oficina_db"; 

$conexao = mysqli_connect($host, $usuario, $senha, $banco);

if (!$conexao) {
    die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
}
mysqli_set_charset($conexao, "utf8");
?>