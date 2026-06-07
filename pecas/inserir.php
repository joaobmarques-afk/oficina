<?php
require_once "../sessao.php";
require_once "../conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $preco_unitario = mysqli_real_escape_string($conexao, $_POST['preco_unitario']);
    $estoque = mysqli_real_escape_string($conexao, $_POST['estoque']);

    if (empty($nome) || empty($preco_unitario) || empty($estoque)) {
        $erro = "Todos os campos são obrigatórios!";
    } else {
        $sql = "INSERT INTO pecas (nome, preco_unitario, estoque) VALUES ('$nome', '$preco_unitario', '$estoque')";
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
    <title>Cadastrar Peça</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-box-seam"></i> Cadastrar Nova Peça</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($erro)): ?>
                            <div class="alert alert-danger"><?php echo $erro; ?></div>
                        <?php endif; ?>
                        
                        <form action="inserir.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nome da Peça *</label>
                                <input type="text" class="form-control" name="nome" placeholder="Ex: Pastilha de Freio" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Preço Unitário (R$) *</label>
                                    <input type="number" class="form-control" name="preco_unitario" step="0.01" placeholder="0.00" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Quantidade em Estoque *</label>
                                    <input type="number" class="form-control" name="estoque" placeholder="Ex: 10" required>
                                </div>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-success">Salvar Peça</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>