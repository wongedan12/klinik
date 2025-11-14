<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="container py-4">
    <h4 class="mb-4 text-center">Jadwal Dokter</h4>

    <div id="carouselDokter" class="carousel slide" data-bs-interval="false">
        <div class="carousel-inner text-center">
            <?php foreach ($dokter as $index => $d): ?>
            <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
                <img src="<?= base_url('img/'.$d['foto']) ?>" alt="<?= $d['nama'] ?>" class="rounded-circle border border-white shadow-sm" width="381" height="360">
                <div class="dokter-info">
                    <h5><?= esc($d['nama']) ?></h5>
                    <p><?= esc($d['spesialis']) ?></p>

                    <table class="table table-bordered jadwal-table">
                        <tr class="tabel">
                            <th>Senin</th><th>Selasa</th><th>Rabu</th>
                            <th>Kamis</th><th>Jum’at</th><th>Sabtu</th><th>Minggu</th>
                        </tr>
                        <tr>
                            <td><?= esc($d['senin']) ?></td>
                            <td><?= esc($d['selasa']) ?></td>
                            <td><?= esc($d['rabu']) ?></td>
                            <td><?= esc($d['kamis']) ?></td>
                            <td><?= esc($d['jumat']) ?></td>
                            <td><?= esc($d['sabtu']) ?></td>
                            <td><?= esc($d['minggu']) ?></td>
                        </tr>
                    </table>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselDokter" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselDokter" data-bs-slide="next">
  <span>
    <img src="panah-kanan.png" alt="Next" style="width:30px; height:30px;">
  </span>
</button>
    </div>
</div>
<?= $this->endSection(); ?>
