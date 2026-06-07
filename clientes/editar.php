<?php
require_once "../sessao.php";
require_once "../conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = mysqli_real_escape_string($conexao, $_POST['id']);
    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $cpf = mysqli_real_escape_string($conexao, trim($_POST['cpf']));
    $telefone = mysqli_real_escape_string($conexao, trim($_POST['telefone']));
    $email = mysqli_real_escape_string($conexao, trim($_POST['email']));

    if (empty($nome) || empty($cpf)) {
        $erro = "Nome e CPF são obrigatórios!";
    } else {
        $sql_update = "UPDATE clientes SET nome='$nome', cpf='$cpf', telefone='$telefone', email='$email' WHERE id='$id'";
        if (mysqli_query($conexao, $sql_update)) {
            header("Location: listar.php");
            exit();
        } else {
            $erro = "Erro ao atualizar: " . mysqli_error($conexao);
        }
    }
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = mysqli_real_escape_string($conexao, $_GET['id']);
    $sql_busca = "SELECT * FROM clientes WHERE id = '$id'";
    $resultado = mysqli_query($conexao, $sql_busca);

    if (mysqli_num_rows($resultado) == 1) {
        $cliente = mysqli_fetch_assoc($resultado);
    } else {
        header("Location: listar.php");
        exit();
    }
} else {

    header("Location: listar.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Editar Cliente</h4>
                    </div>
                    <div class="card-body p-4">
                        
                        <?php if (!empty($erro)): ?>
                            <div class="alert alert-danger"><?php echo $erro; ?></div>
                        <?php endif; ?>

                        <form action="editar.php?id=<?php echo $cliente['id']; ?>" method="POST">
                            <input type="hidden" name="id" value="<?php echo $cliente['id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nome Completo *</label>
                                <input type="text" class="form-control" name="nome" value="<?php echo $cliente['nome']; ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">CPF *</label>
                                    <input type="text" class="form-control" name="cpf" value="<?php echo $cliente['cpf']; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Telefone</label>
                                    <input type="text" class="form-control" name="telefone" value="<?php echo $cliente['telefone']; ?>">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">E-mail</label>
                                <input type="email" class="form-control" name="email" value="<?php echo $cliente['email']; ?>">
                            </div>

                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="listar.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Salvar Alterações</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>