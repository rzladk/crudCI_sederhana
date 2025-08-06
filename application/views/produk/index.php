<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Produk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    <h2>Daftar Produk</h2>

    <form class="mb-3" method="get" action="<?= base_url('produk') ?>">
        <div class="row g-2">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Cari nama..." value="<?= $this->input->get('search') ?>">
            </div>
            <div class="col-md-3">
                <select name="order" class="form-select">
                    <option value="id">Urutkan berdasarkan ID</option>
                    <option value="name">Nama</option>
                    <option value="price">Harga</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="dir" class="form-select">
                    <option value="asc">ASC</option>
                    <option value="desc">DESC</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary">Cari</button>
            </div>
        </div>
    </form>

    <a href="<?= site_url('produk/tambah') ?>" class="btn btn-success mb-3">+ Tambah Produk</a>
    <a href="<?= base_url('produk/kalkulator') ?>" class="btn btn-secondary mb-3">Kalkulator Harga</a>

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>ID</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Formula</th><th>Dibuat</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produk as $p): ?>
            <tr>
                <td><?= $p->id ?></td>
                <td><?= $p->name ?></td>
                <td><?= number_format($p->price, 2) ?></td>
                <td><?= $p->stock ?></td>
                <td><?= $p->formula ?></td>
                <td><?= $p->created_at ?></td>
                <td>
                    <a href="<?= base_url('produk/edit/' . $p->id) ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="<?= base_url('produk/hapus/' . $p->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</body>
</ht
