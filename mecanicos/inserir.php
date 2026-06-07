<?php
require_once "../sessao.php";
require_once "../conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $especialidade = mysqli_real_escape_string($conexao, trim($_POST['especialidade']));
    $telefone = mysqli_real_escape_string($conexao, trim($_POST['telefone']));

    if (empty($nome) || empty($especialidade)) {
        $erro = "Nome e Especialidade são obrigatórios!";
    } else {
        $sql = "INSERT INTO mecanicos (nome, especialidade, telefone) VALUES ('$nome', '$especialidade', '$telefone')";
        if (mysqli_query($conexao, $sql)) {
            header("Location: listar.php");
            exit();
        } else {
            $erro = "Erro: " . mysqli_error($conexao);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Novo Mecânico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-person-plus"></i> Novo Mecânico</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($erro)): ?>
                            <div class="alert alert-danger"><?php echo $erro; ?></div>
                        <?php endif; ?>
                        <form action="inserir.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nome *</label>
                                <input type="text" class="form-control" name="nome" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Especialidade *</label>
                                <input type="text" class="form-control" name="especialidade" placeholder="Ex: Motor, Suspensão..." required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Telefone</label>
                                <input type="text" class="form-control" name="telefone">
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-success">Salvar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>