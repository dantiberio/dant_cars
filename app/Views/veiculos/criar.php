<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastrar Veículo - Dant Cars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-semibold">Dant Cars</span>
            <a href="<?= base_url('veiculos') ?>" class="btn btn-outline-light btn-sm">Ver estoque</a>
        </div>
    </nav>

    <main class="container py-5">
        <div class="mx-auto" style="max-width: 720px;">
            <header class="mb-4">
                <p class="text-uppercase text-secondary small fw-semibold mb-1">Cadastro</p>
                <h1 class="h3 mb-0">Adicionar veículo</h1>
            </header>

            <form action="<?= base_url('veiculos/salvar') ?>" method="post" class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="marca" class="form-label">Marca</label>
                            <input type="text" id="marca" name="marca" class="form-control" placeholder="Ex: Toyota" required>
                        </div>
                        <div class="col-md-6">
                            <label for="modelo" class="form-label">Modelo</label>
                            <input type="text" id="modelo" name="modelo" class="form-control" placeholder="Ex: Corolla" required>
                        </div>
                        <div class="col-md-6">
                            <label for="preco" class="form-label">Preço</label>
                            <div class="input-group">
                                <span class="input-group-text">R$</span>
                                <input type="number" id="preco" step="0.01" name="preco" class="form-control" placeholder="85000.00" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="cor" class="form-label">Cor</label>
                            <input type="text" id="cor" name="cor" class="form-control" placeholder="Ex: Prata" required>
                        </div>
                        <div class="col-12">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select">
                                <option value="Disponível">Disponível</option>
                                <option value="Vendido">Vendido</option>
                                <option value="Reservado">Reservado</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="<?= base_url('veiculos') ?>" class="btn btn-light">Cancelar</a>
                        <button type="submit" class="btn btn-dark">Salvar veículo</button>
                    </div>
                </div>
            </form>
        </div>
    </main>
</body>
</html>