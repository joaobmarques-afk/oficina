<?php
require_once "../sessao.php";
require_once "../conexao.php";

$sql = "SELECT * FROM clientes ORDER BY nome ASC";
$resultado = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-people"></i> Gerenciar Clientes</h2>
            <div>
                <a href="../dashboard.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
                <a href="inserir.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Novo Cliente</a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>CPF</th>
                            <th>Telefone</th>
                            <th>E-mail</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($resultado) > 0) {
                            while ($cliente = mysqli_fetch_assoc($resultado)) {
                                echo "<tr>";
                                echo "<td>" . $cliente['id'] . "</td>";
                                echo "<td>" . $cliente['nome'] . "</td>";
                                echo "<td>" . $cliente['cpf'] . "</td>";
                                echo "<td>" . $cliente['telefone'] . "</td>";
                                echo "<td>" . $cliente['email'] . "</td>";
                                echo "<td class='text-center'>
                                        <a href='editar.php?id=" . $cliente['id'] . "' class='btn btn-primary btn-sm'><i class='bi bi-pencil'></i></a>
                                        <a href='excluir.php?id=" . $cliente['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Tem certeza que deseja excluir este cliente?\")'><i class='bi bi-trash'></i></a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center py-4'>Nenhum cliente cadastrado ainda.</td></tr>";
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