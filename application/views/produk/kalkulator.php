<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Harga</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    <h2>Kalkulator Harga Produk</h2>

    <form id="calc-form">
        <div class="mb-3">
            <label>Pilih Produk</label>
            <select id="produk" class="form-select" required>
                <option value="">-- Pilih Produk --</option>
                <?php foreach ($produk as $p): ?>
                    <option 
                        value="<?= $p->id ?>" 
                        data-price="<?= $p->price ?>" 
                        data-formula="<?= $p->formula ?>">
                        <?= $p->name ?> (<?= $p->formula ?>)
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" id="quantity" class="form-control" required>
        </div>

        <div class="mb-3" id="area-inputs" style="display: none;">
            <label>Panjang</label>
            <input type="number" id="panjang" class="form-control">
            <label>Lebar</label>
            <input type="number" id="lebar" class="form-control">
        </div>

        <button type="button" class="btn btn-primary" onclick="hitung()">Hitung Total</button>
        <a href="<?= base_url('produk') ?>" class="btn btn-secondary">Kembali</a>
    </form>

    <h4 class="mt-4">Total Harga: <span id="total-harga">-</span></h4>

    <script>
        const produkSelect = document.getElementById('produk');
        const areaInputs = document.getElementById('area-inputs');

        produkSelect.addEventListener('change', function () {
            const formula = this.selectedOptions[0].getAttribute('data-formula');
            areaInputs.style.display = (formula === 'area') ? 'block' : 'none';
        });

        function hitung() {
            const selected = produkSelect.selectedOptions[0];
            const price = parseFloat(selected.getAttribute('data-price'));
            const formula = selected.getAttribute('data-formula');
            const qty = parseFloat(document.getElementById('quantity').value);

            let total = 0;
            if (formula === 'unit') {
                total = qty * price;
            } else if (formula === 'area') {
                const panjang = parseFloat(document.getElementById('panjang').value);
                const lebar = parseFloat(document.getElementById('lebar').value);
                total = qty * panjang * lebar * price;
            }

            document.getElementById('total-harga').innerText = 'Rp ' + total.toLocaleString('id-ID', { minimumFractionDigits: 2 });
        }
    </script>
</body>
</html>
