<?php
require_once "../sessao.php";
require_once "../conexao.php";

$erro = "";

$sql_clientes = "SELECT id, nome FROM clientes ORDER BY nome ASC";
$resultado_clientes = mysqli_query($conexao, $sql_clientes);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $placa = mysqli_real_escape_string($conexao, trim($_POST['placa']));
    $marca = mysqli_real_escape_string($conexao, trim($_POST['marca']));
    $modelo = mysqli_real_escape_string($conexao, trim($_POST['modelo']));
    $ano = mysqli_real_escape_string($conexao, trim($_POST['ano']));
    $cliente_id = mysqli_real_escape_string($conexao, $_POST['cliente_id']);

    if (empty($placa) || empty($marca) || empty($modelo) || empty($cliente_id)) {
        $erro = "Preencha todos os campos obrigatórios (Placa, Marca, Modelo e Proprietário)!";
    } else {
        $sql_insert = "INSERT INTO veiculos (placa, marca, modelo, ano, cliente_id) 
                       VALUES ('$placa', '$marca', '$modelo', '$ano', '$cliente_id')";

        if (mysqli_query($conexao, $sql_insert)) {
            header("Location: listar.php");
            exit();
        } else {
            $erro = "Erro ao cadastrar veículo: " . mysqli_error($conexao);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Novo Veículo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-car-front"></i> Cadastrar Novo Veículo</h4>
                    </div>
                    <div class="card-body p-4">

                        <?php if (!empty($erro)): ?>
                            <div class="alert alert-danger"><?php echo $erro; ?></div>
                        <?php endif; ?>

                        <form action="inserir.php" method="POST">
                            
                            <div class="mb-3">
                                <label for="cliente_id" class="form-label fw-bold">Proprietário (Cliente) *</label>
                                <select class="form-select" id="cliente_id" name="cliente_id" required>
                                    <option value="">-- Selecione o Dono do Veículo --</option>
                                    <?php
                                    while ($cli = mysqli_fetch_assoc($resultado_clientes)) {
                                        echo "<option value='" . $cli['id'] . "'>" . $cli['nome'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="placa" class="form-label fw-bold">Placa *</label>
                                    <input type="text" class="form-control" id="plaka" name="placa" placeholder="ABC1D23" max-length="7" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="marca" class="form-label fw-bold">Marca *</label>
                                    <input type="text" class="form-control" id="marca" name="marca" placeholder="Ex: Chevrolet" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="modelo" class="form-label fw-bold">Modelo *</label>
                                    <input type="text" class="form-control" id="modelo" name="modelo" placeholder="Ex: Onix" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="ano" class="form-label fw-bold">Ano</label>
                                    <input type="number" class="form-control" id="ano" name="ano" placeholder="Ex: 2022">
                                </div>
                            </div>

                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="listar.php" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Cancelar</a>
                                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Salvar Veículo</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>