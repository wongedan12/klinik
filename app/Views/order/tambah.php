<?= $this->extend('layout/header'); ?>
<?= $this->section('content'); ?>
<div class="container">
    <div class="row">
        <h3 class="mt-2">Form Tambah order</h3>
        <form action="/order/simpan" method="post" class="mt-4" enctype="multipart/form-data">
            <?= csrf_field(); ?>
            <div class="form-group row">
                <label for="inputpelanggan" class="col-sm-2 col-form-label">pelanggan</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" <?= ($validation->hasError('pelanggan')) ? 'is-invalid' : ''; ?>name="pelanggan" autofocus>
                    <div class="invalid-feedback">
                        <?= $validation->getError('pelanggan'); ?>
                    </div>
                </div>
            </div>
            <div class="form-group row">
                <label for="inputdate" class="col-sm-2 col-form-label">date</label>
                <div class="col-sm-10">
                    <input type="date" class="form-control" name="date" value="<?= old('date');?>">
                </div>
            <div class="form-group row">
                <label for="inputapproved_status" class="col-sm-2 col-form-label">approved status</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="approved_status" value="<?= old('approved_status');?>">
                </div>
            </div>
            <div class="form-group row">
                <label for="inputorder_status" class="col-sm-2 col-form-label">order status</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="order_status" value="<?= old('order_status');?>">
                </div>
          
                    <label class="custom-file-label" for="customFile" hidden>Choose File</label>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </form>

<?= $this->endSection(); ?>