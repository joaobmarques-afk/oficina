<?php
// Proteção e conexão com o banco
require_once "../sessao.php";
require_once "../conexao.php";

/* Consulta Avançada com INNER JOIN para buscar o nome do dono */
$sql = "SELECT veiculos.*, clientes.nome AS dono_nome 
        FROM veiculos 
        INNER JOIN clientes ON veiculos.cliente_id = clientes.id 
        ORDER BY veiculos.placa ASC";

$resultado = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Veículos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-car-front"></i> Gerenciar Veículos</h2>
            <div>
                <a href="../dashboard.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                <a href="inserir.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Novo Veículo</a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Placa</th>
                            <th>Marca/Modelo</th>
                            <th>Ano</th>
                            <th>Proprietário (Cliente)</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($resultado) > 0) {
                            while ($veiculo = mysqli_fetch_assoc($resultado)) {
                                echo "<tr>";
                                echo "<td><span class='badge bg-secondary font-monospace fs-6'>" . strtoupper($veiculo['placa']) . "</span></td>";
                                echo "<td>" . $veiculo['marca'] . " / " . $veiculo['modelo'] . "</td>";
                                echo "<td>" . $veiculo['ano'] . "</td>";
                                echo "<td><i class='bi bi-person text-muted'></i> " . $veiculo['dono_nome'] . "</td>";
                                echo "<td class='text-center'>
                                        <a href='editar.php?id=" . $veiculo['id'] . "' class='btn btn-primary btn-sm'><i class='bi bi-pencil'></i></a>
                                        <a href='excluir.php?id=" . $veiculo['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Deseja excluir este veículo?\")'><i class='bi bi-trash'></i></a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center py-4'>Nenhum veículo cadastrado ainda.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>