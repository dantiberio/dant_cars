<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dant Cars - Estoque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-semibold">Dant Cars</span>
            <a href="<?= base_url('veiculos/criar') ?>" class="btn btn-outline-light btn-sm">Novo veículo</a>
        </div>
    </nav>

    <main class="container py-5">
        <header class="mb-4">
            <p class="text-uppercase text-secondary small fw-semibold mb-1">Estoque atual</p>
            <h1 class="h3 mb-0">Veículos disponíveis</h1>
        </header>

        <div class="row g-4">
            <?php if (!empty($veiculos)): ?>
                <?php foreach ($veiculos as $carro): ?>
                    <div class="col-sm-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <h2 class="h5 card-title mb-3"><?= esc($carro['marca']) ?> <?= esc($carro['modelo']) ?></h2>
                                    <span class="badge <?= $carro['status'] === 'Vendido' ? 'bg-danger' : ($carro['status'] === 'Reservado' ? 'bg-warning text-dark' : 'bg-success') ?>">
                                        <?= esc($carro['status']) ?>
                                    </span>
                                </div>
                                <p class="card-text text-secondary mb-2"><?= esc($carro['cor']) ?></p>
                                <p class="h5 mb-0 text-dark">R$ <?= number_format($carro['preco'], 2, ',', '.') ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-secondary mb-0">Nenhum veículo cadastrado no momento.</div>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>