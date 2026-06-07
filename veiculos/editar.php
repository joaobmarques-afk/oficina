<?php
require_once "../sessao.php";
require_once "../conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = mysqli_real_escape_string($conexao, $_POST['id']);
    $cliente_id = mysqli_real_escape_string($conexao, $_POST['cliente_id']);
    $placa = mysqli_real_escape_string($conexao, trim($_POST['placa']));
    $marca = mysqli_real_escape_string($conexao, trim($_POST['marca']));
    $modelo = mysqli_real_escape_string($conexao, trim($_POST['modelo']));
    $ano = mysqli_real_escape_string($conexao, trim($_POST['ano']));

    if (empty($placa) || empty($marca) || empty($modelo) || empty($cliente_id)) {
        $erro = "Preencha todos os campos obrigatórios!";
    } else {
        $sql_update = "UPDATE veiculos SET cliente_id='$cliente_id', placa='$placa', marca='$marca', modelo='$modelo', ano='$ano' WHERE id='$id'";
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
    $sql_busca = "SELECT * FROM veiculos WHERE id = '$id'";
    $resultado = mysqli_query($conexao, $sql_busca);
    
    if (mysqli_num_rows($resultado) == 1) {
        $veiculo = mysqli_fetch_assoc($resultado);
    } else {
        header("Location: listar.php");
        exit();
    }
} else {
    header("Location: listar.php");
    exit();
}

$sql_clientes = "SELECT id, nome FROM clientes ORDER BY nome ASC";
$resultado_clientes = mysqli_query($conexao, $sql_clientes);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Veículo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Editar Veículo</h4>
                    </div>
                    <div class="card-body p-4">
                        
                        <?php if (!empty($erro)): ?>
                            <div class="alert alert-danger"><?php echo $erro; ?></div>
                        <?php endif; ?>

                        <form action="editar.php?id=<?php echo $veiculo['id']; ?>" method="POST">
                            <input type="hidden" name="id" value="<?php echo $veiculo['id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Proprietário (Cliente) *</label>
                                <select class="form-select" name="cliente_id" required>
                                    <?php
                                    while ($cli = mysqli_fetch_assoc($resultado_clientes)) {
                                        $selecionado = ($cli['id'] == $veiculo['cliente_id']) ? "selected" : "";
                                        echo "<option value='" . $cli['id'] . "' $selecionado>" . $cli['nome'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Placa *</label>
                                <input type="text" class="form-control" name="placa" value="<?php echo $veiculo['placa']; ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Marca *</label>
                                    <input type="text" class="form-control" name="marca" value="<?php echo $veiculo['marca']; ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Modelo *</label>
                                    <input type="text" class="form-control" name="modelo" value="<?php echo $veiculo['modelo']; ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Ano</label>
                                    <input type="number" class="form-control" name="ano" value="<?php echo $veiculo['ano']; ?>">
                                </div>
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