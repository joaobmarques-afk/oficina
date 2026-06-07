<?php
require_once "../sessao.php";
require_once "../conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $veiculo_id = $_POST['veiculo_id'];
    $mecanico_id = $_POST['mecanico_id'];
    $peca_id = $_POST['peca_id'];
    $quantidade_pecas = intval($_POST['quantidade_pecas']);
    $descricao_defeito = mysqli_real_escape_string($conexao, trim($_POST['descricao_defeito']));
    $valor_servico = floatval($_POST['valor_servico']);
    $status = $_POST['status'];
    $data_entrada = $_POST['data_entrada'];

    $busca_preco = mysqli_query($conexao, "SELECT preco_unitario FROM pecas WHERE id = '$peca_id'");
    $peca_data = mysqli_fetch_assoc($busca_preco);
    $preco_unitario = floatval($peca_data['preco_unitario']);

    $valor_total = $valor_servico + ($preco_unitario * $quantidade_pecas);

    $sql = "UPDATE ordens_servico SET 
                veiculo_id='$veiculo_id', 
                mecanico_id='$mecanico_id', 
                peca_id='$peca_id', 
                quantidade_pecas='$quantidade_pecas', 
                descricao_defeito='$descricao_defeito', 
                valor_servico='$valor_servico', 
                valor_total='$valor_total', 
                status='$status', 
                data_entrada='$data_entrada' 
            WHERE id='$id'";

    if (mysqli_query($conexao, $sql)) {
        header("Location: listar.php");
        exit();
    } else {
        $erro = "Erro ao atualizar OS: " . mysqli_error($conexao);
    }
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = mysqli_real_escape_string($conexao, $_GET['id']);
    $res_os = mysqli_query($conexao, "SELECT * FROM ordens_servico WHERE id = '$id'");
    if (mysqli_num_rows($res_os) == 1) {
        $os_atual = mysqli_fetch_assoc($res_os);
    } else {
        header("Location: listar.php");
        exit();
    }
} else {
    header("Location: listar.php");
    exit();
}

$veiculos = mysqli_query($conexao, "SELECT id, placa, modelo FROM veiculos ORDER BY placa ASC");
$mecanicos = mysqli_query($conexao, "SELECT id, nome FROM mecanicos ORDER BY nome ASC");
$pecas = mysqli_query($conexao, "SELECT id, nome, preco_unitario FROM pecas ORDER BY nome ASC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar OS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Editar OS #<?php echo $os_atual['id']; ?></h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($erro)): ?>
                            <div class="alert alert-danger"><?php echo $erro; ?></div>
                        <?php endif; ?>

                        <form action="editar.php?id=<?php echo $os_atual['id']; ?>" method="POST">
                            <input type="hidden" name="id" value="<?php echo $os_atual['id']; ?>">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Data de Entrada *</label>
                                    <input type="date" class="form-control" name="data_entrada" value="<?php echo $os_atual['data_entrada']; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Status *</label>
                                    <select class="form-select" name="status" required>
                                        <option value="Em Aberto" <?php if($os_atual['status']=='Em Aberto') echo 'selected'; ?>>Em Aberto</option>
                                        <option value="Finalizado" <?php if($os_atual['status']=='Finalizado') echo 'selected'; ?>>Finalizado</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Veículo *</label>
                                <select class="form-select" name="veiculo_id" required>
                                    <?php 
                                    while($v = mysqli_fetch_assoc($veiculos)) {
                                        $sel = ($v['id'] == $os_atual['veiculo_id']) ? 'selected' : '';
                                        echo "<option value='{$v['id']}' {$sel}>{$v['placa']} - {$v['modelo']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Mecânico Responsável *</label>
                                <select class="form-select" name="mecanico_id" required>
                                    <?php 
                                    while($m = mysqli_fetch_assoc($mecanicos)) {
                                        $sel = ($m['id'] == $os_atual['mecanico_id']) ? 'selected' : '';
                                        echo "<option value='{$m['id']}' {$sel}>{$m['nome']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label fw-bold">Peça Utilizada *</label>
                                    <select class="form-select" name="peca_id" required>
                                        <?php 
                                        while($p = mysqli_fetch_assoc($pecas)) {
                                            $sel = ($p['id'] == $os_atual['peca_id']) ? 'selected' : '';
                                            echo "<option value='{$p['id']}' {$sel}>{$p['nome']} (R$ {$p['preco_unitario']})</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Qtd de Peças *</label>
                                    <input type="number" class="form-control" name="quantidade_pecas" value="<?php echo $os_atual['quantidade_pecas']; ?>" min="1" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Mão de Obra / Valor do Serviço (R$)</label>
                                <input type="number" class="form-control" name="valor_servico" step="0.01" value="<?php echo $os_atual['valor_servico']; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Descrição do Defeito</label>
                                <textarea class="form-control" name="descricao_defeito" rows="3"><?php echo $os_atual['descricao_defeito']; ?></textarea>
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