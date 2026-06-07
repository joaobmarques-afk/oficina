<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once "sessao.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Oficina Mecânica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php"><i class="bi bi-wrench-adjustable"></i> Oficina AutoTech</a>
            <button class="navbar-toggler" type="text-shadow" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">Início</a>
                    </li>
                   <li class="nav-item">
                        <a class="nav-link" href="clientes/listar.php">Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="veiculos/listar.php">Veículos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ordens_servico/listar.php">Ordens de Serviço</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="mecanicos/listar.php">Mecânicos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pecas/listar.php">Peças</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center text-white">
                    <span class="me-3 small">Olá, <strong><?php echo $_SESSION['usuario_nome']; ?></strong> (<?php echo $_SESSION['usuario_perfil']; ?>)</span>
                    <a href="logout.php" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Sair</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border">
                    <div class="container-fluid py-2">
                        <h1 class="display-5 fw-bold text-primary">Painel de Controle</h1>
                        <p class="col-md-8 fs-4 text-muted">Bem-vindo ao sistema de gerenciamento integrado da oficina. Use o menu superior ou os cards abaixo para gerenciar os serviços.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <div class="display-6 text-primary mb-2"><i class="bi bi-file-earmark-text"></i></div>
                        <h5 class="card-title">Ordens de Serviço</h5>
                        <p class="card-text text-muted">Gerencie ordens de serviço, adicione novas manutenções e altere status.</p>
                        <a href="ordens_servico/listar.php" class="btn btn-outline-primary btn-sm">Acessar OS</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <div class="display-6 text-success mb-2"><i class="bi bi-people"></i></div>
                        <h5 class="card-title">Clientes e Carros</h5>
                        <p class="card-text text-muted">Cadastre novos clientes e vincule os veículos de maneira simples.</p>
                        <a href="clientes/listar.php" class="btn btn-outline-success btn-sm">Gerenciar Frota</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <div class="display-6 text-warning mb-2"><i class="bi bi-gear"></i></div>
                        <h5 class="card-title">Peças e Estoque</h5>
                        <p class="card-text text-muted">Acompanhe a quantidade de peças disponíveis e valores unitários.</p>
                        <a href="pecas/listar.php" class="btn btn-outline-warning btn-sm">Ver Estoque</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>