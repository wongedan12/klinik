<?= $this->extend('layout/header'); ?>
<?= $this->section('content'); ?>

<div class="container">
    <div class="row">
        <h3 class="mt-2">Form Ubah order</h3>
        <form action="/order/update/<?= $order['id'] ?>" method="post" class="mt-4" enctype="multipart/form-data">
            <?= csrf_field(); ?>
            <div class="form-group row">
                <label for="inputpelanggan" class="col-sm-2 col-form-label">pelanggan</label>
                <div class="col-sm-4">
                    <input type="text"
                           id="inputpelanggan"
                           class="form-control <?= ($validation->hasError('pelanggan')) ? 'is-invalid' : ''; ?>"
                           name="pelanggan"
                           value="<?= (old('pelanggan')) ? old('pelanggan') : $order['pelanggan'] ?>"
                           required>
                    <div class="invalid-feedback">
                        <?= $validation->getError('pelanggan'); ?>
                    </div>
                </div>
            </div>
            <div class="form-group row">
                <label for="inputdate" class="col-sm-2 col-form-label">date</label>
                <div class="col-sm-10">
                    <input type="date"
                           id="inputdate"
                           class="form-control"
                           name="date"
                           value="<?= (old('date')) ? old('date') : $order['date']; ?>"
                           required>
                </div>
            </div>
            <div class="form-group row">
                <label for="inputapproved_status" class="col-sm-2 col-form-label">approved_status</label>
                <div class="col-sm-10">
                    <input type="text"
                           id="inputapproved_status"
                           class="form-control"
                           name="approved_status"
                           value="<?= (old('approved_status')) ? old('approved_status') : $order['approved_status']; ?>"
                           required>
                </div>
            </div>
            <div class="form-group row">
                <label for="inputTahun" class="col-sm-2 col-form-label">order status</label>
                <div class="col-sm-10">
                    <input type="text"
                           id="inputTahun"
                           class="form-control"
                           name="order_status"
                           value="<?= (old('order_status')) ? old('order_status') : $order['order_status']; ?>"
                           required>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>

        </form>
    </div>
</div>
<?= $this->endSection(); ?>