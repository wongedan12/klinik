<?= $this->extend('Layout/header'); ?>

<?= $this->section('content'); ?>
<div class="container">
    <div class="row">
        <div class="col">
            <table class="table">
                <h1>Order</h1>
                <?php

 if(session()->getFlashdata('pesan')): ?>
                <div class="alert alert-success" role="alert">
                    <?= session()->getFlashdata('pesan');?>
                </div>
                <?php endif;?>
                <a href="/order/tambah" class="btn btn-primary">Tambah Data order</a>
                <thead>
                    <tr>
                        <th scope="col">Order ID</th>
                        <th scope="col">Pelanggan</th>
                        <th scope="col">Date</th>
                        <th scope="col">Approved Status</th>
                        <th scope="col">Order status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($order as $n) : ?>
                    <tr>   
                    <td><?= $n['id']; ?></td>
                    <td><?= $n['pelanggan']; ?></td>
                    <td><?= $n['date']; ?></td>
                    <td><?= $n['approved_status']; ?></td>
                    <td><?= $n['order_status']; ?></td>
                     <td><a href="/order/<?= $n['id'];?>" class="btn btn-success">Detail</a></td>
                </tr>
                    <?php endforeach;?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>