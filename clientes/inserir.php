<?php
require_once "../sessao.php";
require_once "../conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST['nome']);
    $cpf = trim($_POST['cpf']);
    $telefone = trim($_POST['telefone']);
    $email = trim($_POST['email']);

    if (empty($nome) || empty($cpf)) {
        $erro = "Os campos Nome e CPF são obrigatórios!";
    } else {
        $nome = mysqli_real_escape_string($conexao, $nome);
        $cpf = mysqli_real_escape_string($conexao, $cpf);
        $telefone = mysqli_real_escape_string($conexao, $telefone);

        $sql = "INSERT INTO clientes (nome, cpf, telefone, email) 
                VALUES ('$nome', '$cpf', '$telefone', '$email')";

        if (mysqli_query($conexao, $sql)) {
            header("Location: listar.php");
            exit();
        } else {
            $erro = "Erro ao salvar no banco de dados: " . mysqli_error($conexao);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Cliente - Oficina Mecânica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-person-plus"></i> Cadastrar Novo Cliente</h4>
                    </div>
                    
                    <div class="card-body p-4">
                        
                        <?php if (!empty($erro)): ?>
                            <div class="alert alert-danger"><?php echo $erro; ?></div>
                        <?php endif; ?>

                        <form action="inserir.php" method="POST">
                            
                            <div class="mb-3">
                                <label for="nome" class="form-label fw-bold">Nome Completo *</label>
                                <input type="text" class="form-control" id="nome" name="nome" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="cpf" class="form-label fw-bold">CPF *</label>
                                    <input type="text" class="form-control" id="cpf" name="cpf" placeholder="000.000.000-00" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="telefone" class="form-label fw-bold">Telefone</label>
                                    <input type="text" class="form-control" id="telefone" name="telefone" placeholder="(00) 00000-0000">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold">E-mail</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="cliente@email.com">
                            </div>

                            <hr>
                            
                            <div class="d-flex justify-content-between">
                                <a href="listar.php" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Cancelar</a>
                                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Salvar Cliente</button>
                            </div>

                        </form>

                    </div>
                </div>
                
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>