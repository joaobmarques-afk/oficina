<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema Oficina Mecânica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-login {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="card card-login bg-white">
    <div class="card-body">
        <h3 class="card-title text-center mb-4 text-primary">Oficina Mecânica</h3>
        <p class="text-muted text-center small mb-4">Faça login para acessar o sistema</p>

        <?php if (isset($_GET['erro'])): ?>
            <div class="alert alert-danger text-center p-2 small" role="alert">
                E-mail ou senha incorretos!
            </div>
        <?php endif; ?>

        <form action="logar.php" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label font-weight-bold">E-mail</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="admin@oficina.com" required>
            </div>
            
            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>
                <input type="password" name="senha" id="senha" class="form-control" placeholder="******" required>
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Entrar</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>