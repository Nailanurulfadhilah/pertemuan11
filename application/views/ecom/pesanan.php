
<style>
.product-img {
    width: 45px;
    height: 45px;
    object-fit: contain;
}

.order-card {
    border: 1px solid #dee2e6;
    border-radius: 8px;
    margin-bottom: 18px;
    overflow: hidden;
}

.order-header {
    background-color: #f8f9fa;
    padding: 12px 15px;
}

.order-footer {
    background-color: #f8f9fa;
    padding: 12px 15px;
}
</style>

<div class="container mb-4 mt-4">
    <h2 class="mb-4">Histori Pesanan</h2>

    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php foreach ($pesanan as $order): ?>

        <div class="card order-card">

            <div class="order-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Pesanan #<?= $order['id_pesanan'] ?></strong>
                        <br>
                        <small class="text-muted">
                            Tanggal: <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])) ?>
                        </small>
                    </div>

                    <span class="badge bg-primary">
                        <?= count($order['produk']) ?> jenis produk
                    </span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table mb-0 align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($order['produk'] as $item): ?>

                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= $item['gambar'] ?>"
                                             alt="<?= htmlspecialchars($item['nama_produk']) ?>"
                                             class="me-3 product-img">

                                        <strong>
                                            <?= htmlspecialchars($item['nama_produk']) ?>
                                        </strong>
                                    </div>
                                </td>

                                <td>
                                    Rp <?= number_format(isset($item['harga']) ? $item['harga'] : 0) ?>
                                </td>

                                <td>
                                    <?= $item['jumlah'] ?>
                                </td>

                                <td>
                                    Rp <?= number_format((isset($item['harga']) ? $item['harga'] : 0) * $item['jumlah']) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

            <div class="order-footer d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Total Pesanan</small>
                    <br>
                    <strong class="text-primary">
                        Rp <?= number_format($order['total_pesanan']) ?>
                    </strong>
                </div>

                <?php if (isset($order['status_pembayaran']) &&
                $order['status_pembayaran'] === 'Bayar'): ?>
                <button type="button" class="btn btn-secondary btn-sm" disabled>
                    <i class="fas fa-check-circle"></i>
                    Sudah Bayar
                    </button>
                <?php else: ?>
                    <a href="<?= base_url('pembayaran/' . $order['id_pesanan']) ?>"
                        class="btn btn-success btn-sm">
                        <i class="fas fa-money-bill-wave"></i>
                        Bayar Pesanan
                        </a>
                    <?php endif; ?>
            </div>

        </div>

    <?php endforeach; ?>

</div>
