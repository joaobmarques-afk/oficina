<?php
require_once "../sessao.php";
require_once "../conexao.php";

$erro = "";

$veiculos = mysqli_query($conexao, "SELECT id, placa, modelo FROM veiculos ORDER BY placa ASC");
$mecanicos = mysqli_query($conexao, "SELECT id, nome FROM mecanicos ORDER BY nome ASC");
$pecas = mysqli_query($conexao, "SELECT id, nome, preco_unitario FROM pecas ORDER BY nome ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $veiculo_id = $_POST['veiculo_id'];
    $mecanico_id = $_POST['mecanico_id'];
    $peca_id = $_POST['peca_id'];
    $quantidade_pecas = intval($_POST['quantidade_pecas']);
    $descricao_defeito = mysqli_real_escape_string($conexao, trim($_POST['descricao_defeito']));
    $valor_servico = floatval($_POST['valor_servico']);
    $status = $_POST['status'];
    $data_entrada = $_POST['data_entrada'];

    if (empty($veiculo_id) || empty($mecanico_id) || empty($peca_id) || empty($quantidade_pecas)) {
        $erro = "Preencha todos os campos obrigatórios!";
    } else {

        $busca_preco = mysqli_query($conexao, "SELECT preco_unitario FROM pecas WHERE id = '$peca_id'");
        $peca_data = mysqli_fetch_assoc($busca_preco);
        $preco_unitario = floatval($peca_data['preco_unitario']);

        $valor_total = $valor_servico + ($preco_unitario * $quantidade_pecas);

        $sql = "INSERT INTO ordens_servico (veiculo_id, mecanico_id, peca_id, quantidade_pecas, descricao_defeito, valor_servico, valor_total, status, data_entrada) 
                VALUES ('$veiculo_id', '$mecanico_id', '$peca_id', '$quantidade_pecas', '$descricao_defeito', '$valor_servico', '$valor_total', '$status', '$data_entrada')";
        
        if (mysqli_query($conexao, $sql)) {
            header("Location: listar.php");
            exit();
        } else {
            $erro = "Erro ao salvar OS: " . mysqli_error($conexao);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Nova Ordem de Serviço</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Abrir Nova OS</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($erro)): ?>
                            <div class="alert alert-danger"><?php echo $erro; ?></div>
                        <?php endif; ?>

                        <form action="inserir.php" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Data de Entrada *</label>
                                    <input type="date" class="form-control" name="data_entrada" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Status Inicial *</label>
                                    <select class="form-select" name="status" required>
                                        <option value="Em Aberto">Em Aberto</option>
                                        <option value="Finalizado">Finalizado</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Veículo *</label>
                                <select class="form-select" name="veiculo_id" required>
                                    <option value="">-- Selecione o Veículo --</option>
                                    <?php while($v = mysqli_fetch_assoc($veiculos)) echo "<option value='{$v['id']}'>{$v['placa']} - {$v['modelo']}</option>"; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Mecânico Responsável *</label>
                                <select class="form-select" name="mecanico_id" required>
                                    <option value="">-- Selecione o Mecânico --</option>
                                    <?php while($m = mysqli_fetch_assoc($mecanicos)) echo "<option value='{$m['id']}'>{$m['nome']}</option>"; ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label fw-bold">Peça Utilizada *</label>
                                    <select class="form-select" name="peca_id" required>
                                        <option value="">-- Selecione a Peça --</option>
                                        <?php while($p = mysqli_fetch_assoc($pecas)) echo "<option value='{$p['id']}'>{$p['nome']} (R$ {$p['preco_unitario']})</option>"; ?>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Qtd de Peças *</label>
                                    <input type="number" class="form-control" name="quantidade_pecas" value="1" min="1" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Mão de Obra / Valor do Serviço (R$)</label>
                                <input type="number" class="form-control" name="valor_servico" step="0.01" value="0.00">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Descrição do Defeito</label>
                                <textarea class="form-control" name="descricao_defeito" rows="3" placeholder="Detalhes do problema..."></textarea>
                            </div>

                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-success">Salvar Ordem de Serviço</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>