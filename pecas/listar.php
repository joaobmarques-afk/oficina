<?php
require_once "../sessao.php";
require_once "../conexao.php";

$sql = "SELECT * FROM pecas ORDER BY nome ASC";
$resultado = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Estoque de Peças</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-box-seam"></i> Estoque de Peças</h2>
            <div>
                <a href="../dashboard.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                <a href="inserir.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Nova Peça</a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nome da Peça</th>
                            <th>Preço Unitário</th>
                            <th>Em Estoque</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($resultado) > 0) {
                            while ($peca = mysqli_fetch_assoc($resultado)) {    
                                $preco_formatado = "R$ " . number_format($peca['preco_unitario'], 2, ',', '.');
                                
                                echo "<tr>";
                                echo "<td>" . $peca['id'] . "</td>";
                                echo "<td><strong>" . $peca['nome'] . "</strong></td>";
                                echo "<td>" . $preco_formatado . "</td>";
                                echo "<td>" . $peca['estoque'] . " un.</td>";
                                echo "<td class='text-center'>
                                        <a href='editar.php?id=" . $peca['id'] . "' class='btn btn-primary btn-sm'><i class='bi bi-pencil'></i></a>
                                        <a href='excluir.php?id=" . $peca['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Deseja excluir esta peça?\")'><i class='bi bi-trash'></i></a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center py-4'>Nenhuma peça cadastrada no estoque.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>