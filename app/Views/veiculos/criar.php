<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Veículo - Clara Cars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <h2 class="mb-4">Cadastrar Novo Veículo</h2>
        
        <form action="<?= base_url('veiculos/salvar') ?>" method="post" class="card p-4 shadow-sm">
            <div class="mb-3">
                <label class="form-label">Marca</label>
                <input type="text" name="marca" class="form-control" placeholder="Ex: Toyota" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Modelo</label>
                <input type="text" name="modelo" class="form-control" placeholder="Ex: Corolla" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Preço (R$)</label>
                <input type="number" step="0.01" name="preco" class="form-control" placeholder="Ex: 85000.00" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Cor</label>
                <input type="text" name="cor" class="form-control" placeholder="Ex: Prata" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="Disponível">Disponível</option>
                    <option value="Vendido">Vendido</option>
                    <option value="Reservado">Reservado</option>
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="<?= base_url('veiculos') ?>" class="btn btn-secondary">Voltar</a>
                <button type="submit" class="btn btn-success">Salvar Veículo</button>
            </div>
        </form>
    </div>
</body>
</html>