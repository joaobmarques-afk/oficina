<?php
require_once "../sessao.php";
require_once "../conexao.php";

$query = "SELECT os.*, 
                 v.placa AS veiculo_placa, v.modelo AS veiculo_modelo,
                 m.nome AS mecanico_nome, 
                 p.nome AS peca_nome 
          FROM ordens_servico os
          INNER JOIN veiculos v ON os.veiculo_id = v.id
          INNER JOIN mecanicos m ON os.mecanico_id = m.id
          LEFT JOIN pecas p ON os.peca_id = p.id
          WHERE 1=1";

if (!empty($_GET['placa'])) {
    $placa = mysqli_real_escape_string($conexao, trim($_GET['placa']));
    $query .= " AND v.placa LIKE '%$placa%'";
}
if (!empty($_GET['status'])) {
    $status = mysqli_real_escape_string($conexao, $_GET['status']);
    $query .= " AND os.status = '$status'";
}
if (!empty($_GET['data_entrada'])) {
    $data_entrada = mysqli_real_escape_string($conexao, $_GET['data_entrada']);
    $query .= " AND os.data_entrada = '$data_entrada'";
}

$query .= " ORDER BY os.id DESC";
$resultado = mysqli_query($conexao, $query);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Ordens de Serviço</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fff; font-size: 12px; }
        .table th { background-color: #f8f9fa !important; color: #000 !important; }
        @media print {
            .btn-print { display: none; }
            @page { margin: 1.5cm; }
        }
    </style>
</head>
<body>

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <div>
                <h3 class="mb-1 fw-bold">OFICINA AUTOTECH</h3>
                <p class="text-muted mb-0">Relatório Gerencial de Ordens de Serviço</p>
            </div>
            <div class="text-end">
                <p class="mb-0"><strong>Data de Emissão:</strong> <?php echo date('d/m/Y H:i'); ?></p>
                <p class="small text-muted mb-0">Emitido por: <?php echo $_SESSION['usuario_nome']; ?></p>
            </div>
        </div>

        <div class="text-end mb-3 btn-print">
            <button onclick="window.print();" class="btn btn-danger btn-sm">
                <i class="img-fluid"></i> 🖨️ Confirmar Salvar como PDF
            </button>
            <button onclick="window.close();" class="btn btn-secondary btn-sm">Fechar</button>
        </div>

        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Nº OS</th>
                    <th>Data Entrada</th>
                    <th>Veículo/Placa</th>
                    <th>Mecânico Responsável</th>
                    <th>Peça / Qtd</th>
                    <th>Valor Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($resultado) > 0): ?>
                    <?php while ($os = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <td><strong>#<?php echo $os['id']; ?></strong></td>
                            <td><?php echo date("d/m/Y", strtotime($os['data_entrada'])); ?></td>
                            <td><?php echo $os['veiculo_modelo'] . " (" . strtoupper($os['veiculo_placa']) . ")"; ?></td>
                            <td><?php echo $os['mecanico_nome']; ?></td>
                            <td><?php echo $os['peca_nome'] ? $os['peca_nome'] . " (" . $os['quantidade_pecas'] . "x)" : "Nenhuma"; ?></td>
                            <td><strong>R$ <?php echo number_format($os['valor_total'], 2, ',', '.'); ?></strong></td>
                            <td><?php echo $os['status']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-3 text-muted">Nenhum registro encontrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div class="text-center mt-5 text-muted border-top pt-3 small">
            Fim do relatório - Oficina AutoTech © <?php echo date('Y'); ?>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>