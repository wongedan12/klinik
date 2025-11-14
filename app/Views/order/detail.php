<?= $this->extend('layout/header'); ?>

<?= $this->section('content'); ?>
<div class="container">
    <div class="row">
        <div class="col">
            <h3 class="mt-2 mb-3">Detail order</h3>

            <div class="card mb-3" style="max-width: 600px;">
                <div class="row no-gutters">
                    <div class="col-md-12">
                            <div class="card-body"><?php if (!empty($order)): ?>
                            <p class="card-title"><b><?= $order['id']; ?></b></p>
                            <p class="card-text"><b>Pelanggan:</b> <?= $order['pelanggan']; ?></p>
                            <p class="card-text"><b>Date:</b> <?= $order['date']; ?></p>
                            <p class="card-text"><b>approved status:</b> <?= $order['approved_status']; ?></p>
                            <p class="card-text"><b>order status:</b> <?= $order['order_status']; ?></p>
                            <?php else: ?>
                                <p>Data order tidak ditemukan.</p>
                            <?php endif; ?>
                            <a href="/order/ubah/<?= $order['id']; ?>" class="btn btn-warning">Ubah</a>
                            <form action="/order/<?= $order['id']; ?>" method="post" class="d-inline">
                                <?= csrf_field(); ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                            </form>

                            <br><br>
                            <a href="/order" class="btn btn-secondary btn-sm">Kembali ke Daftar order</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection(); ?>
