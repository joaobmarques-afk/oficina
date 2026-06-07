<?php
require_once "../sessao.php";
require_once "../conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = mysqli_real_escape_string($conexao, $_POST['id']);
    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $especialidade = mysqli_real_escape_string($conexao, trim($_POST['especialidade']));
    $telefone = mysqli_real_escape_string($conexao, trim($_POST['telefone']));

    if (empty($nome) || empty($especialidade)) {
        $erro = "Nome e Especialidade são obrigatórios!";
    } else {
        $sql = "UPDATE mecanicos SET nome='$nome', especialidade='$especialidade', telefone='$telefone' WHERE id='$id'";
        if (mysqli_query($conexao, $sql)) {
            header("Location: listar.php");
            exit();
        } else {
            $erro = "Erro: " . mysqli_error($conexao);
        }
    }
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = mysqli_real_escape_string($conexao, $_GET['id']);
    $resultado = mysqli_query($conexao, "SELECT * FROM mecanicos WHERE id = '$id'");
    if (mysqli_num_rows($resultado) == 1) {
        $mecanico = mysqli_fetch_assoc($resultado);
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
    <title>Editar Mecânico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Editar Mecânico</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($erro)): ?>
                            <div class="alert alert-danger"><?php echo $erro; ?></div>
                        <?php endif; ?>
                        <form action="editar.php?id=<?php echo $mecanico['id']; ?>" method="POST">
                            <input type="hidden" name="id" value="<?php echo $mecanico['id']; ?>">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nome *</label>
                                <input type="text" class="form-control" name="nome" value="<?php echo $mecanico['nome']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Especialidade *</label>
                                <input type="text" class="form-control" name="especialidade" value="<?php echo $mecanico['especialidade']; ?>" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Telefone</label>
                                <input type="text" class="form-control" name="telefone" value="<?php echo $mecanico['telefone']; ?>">
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="listar.php" class="btn btn-secondary">Voltar</a>
                                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>