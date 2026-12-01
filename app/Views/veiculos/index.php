<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Clara Cars - Estoque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Clara Cars - Veículos Disponíveis</h1>
            <a href="<?= base_url('veiculos/criar') ?>" class="btn btn-primary">+ Cadastrar Veículo</a>
        </div>

        <div class="row">
            <?php if (!empty($veiculos)): ?>
                <?php foreach ($veiculos as $carro): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title"><?= esc($carro['marca']) ?> <?= esc($carro['modelo']) ?></h5>
                                <p class="card-text mb-1"><strong>Cor:</strong> <?= esc($carro['cor']) ?></p>
                                <p class="card-text mb-1"><strong>Preço:</strong> R$ <?= number_format($carro['preco'], 2, ',', '.') ?></p>
                                <span class="badge bg-success"><?= esc($carro['status']) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info">Nenhum veículo cadastrado no momento.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>