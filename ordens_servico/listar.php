<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "../sessao.php";
require_once "../conexao.php";

$query = "SELECT os.*, 
                 v.placa AS veiculo_placa, 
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Ordens de Serviço</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="../dashboard.php"><i class="bi bi-wrench-adjustable"></i> Oficina AutoTech</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="../dashboard.php">Início</a></li>
                    <li class="nav-item"><a class="nav-link active" href="listar.php">Ordens de Serviço</a></li>
                </ul>
                <div class="text-white small me-3">Olá, <strong><?php echo $_SESSION['usuario_nome']; ?></strong></div>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary fw-bold"><i class="bi bi-file-earmark-text"></i> Ordens de Serviço</h2>
            <div class="d-flex gap-2">
                <a href="../dashboard.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                <a href="relatorio_pdf.php?<?php echo $_SERVER['QUERY_STRING']; ?>" target="_blank" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Imprimir PDF</a>
                <a href="inserir.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Nova OS</a>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold text-secondary py-3">
                <i class="bi bi-search"></i> Busca Avançada de Serviços
            </div>
            <div class="card-body bg-white rounded-bottom">
                <form method="GET" action="listar.php" class="row g-3 align-items-end">
                    
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Filtrar por Placa</label>
                        <input type="text" name="placa" class="form-control" placeholder="Ex: ABC-1234" value="<?php echo $_GET['placa'] ?? ''; ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Filtrar por Status</label>
                        <select name="status" class="form-select">
                            <option value="">-- Todos --</option>
                            <option value="Em Aberto" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Em Aberto') ? 'selected' : ''; ?>>Em Aberto</option>
                            <option value="Finalizado" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Finalizado') ? 'selected' : ''; ?>>Finalizado</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Data de Entrada</label>
                        <input type="date" name="data_entrada" class="form-control" value="<?php echo $_GET['data_entrada'] ?? ''; ?>">
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Filtrar</button>
                        <a href="listar.php" class="btn btn-outline-secondary w-100"><i class="bi bi-x-circle"></i> Limpar</a>
                    </div>

                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary text-white">
                        <tr>
                            <th>Nº OS</th>
                            <th>Data Entrada</th>
                            <th>Placa</th>
                            <th>Mecânico</th>
                            <th>Peça Aplicada</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($resultado) > 0): ?>
                            <?php while ($os = mysqli_fetch_assoc($resultado)): 
                                $data_formatada = date("d/m/Y", strtotime($os['data_entrada']));
                                $total_formatada = "R$ " . number_format($os['valor_total'], 2, ',', '.');
                                $badge_status = ($os['status'] == 'Finalizado') ? 'bg-success' : 'bg-warning text-dark';
                            ?>
                                <tr>
                                    <td><strong>#<?php echo $os['id']; ?></strong></td>
                                    <td><?php echo $data_formatada; ?></td>
                                    <td><span class="badge bg-secondary font-monospace"><?php echo strtoupper($os['veiculo_placa']); ?></span></td>
                                    <td><?php echo $os['mecanico_nome']; ?></td>
                                    <td><?php echo $os['peca_nome'] ? $os['peca_nome'] . " (".$os['quantidade_pecas']."x)" : "Nenhuma"; ?></td>
                                    <td><strong><?php echo $total_formatada; ?></strong></td>
                                    <td><span class="badge <?php echo $badge_status; ?>"><?php echo $os['status']; ?></span></td>
                                    <td class="text-center">
                                        <a href="editar.php?id=<?php echo $os['id']; ?>" class="btn btn-primary btn-sm me-1"><i class="bi bi-pencil"></i></a>
                                        <a href="excluir.php?id=<?php echo $os['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir esta OS?')"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Nenhuma Ordem de Serviço encontrada com os filtros selecionados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>