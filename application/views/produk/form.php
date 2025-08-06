<!DOCTYPE html>
<html>
<head>
    <title>Form Produk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    <h2><?= $action == 'tambah' ? 'Tambah' : 'Edit' ?> Produk</h2>

    <form method="post">
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="name" class="form-control" value="<?= isset($produk) ? $produk->name : '' ?>" required>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?= isset($produk) ? $produk->price : '' ?>" required>
        </div>
        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control" value="<?= isset($produk) ? $produk->stock : '' ?>" required>
        </div>
        <div class="mb-3">
            <label>Formula</label>
            <select name="formula" class="form-select" required>
                <option value="unit" <?= isset($produk) && $produk->formula == 'unit' ? 'selected' : '' ?>>Unit</option>
                <option value="area" <?= isset($produk) && $produk->formula == 'area' ? 'selected' : '' ?>>Area</option>
            </select>
        </div>
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a href="<?= base_url('produk') ?>" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>
