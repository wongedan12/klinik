<section class="services-section">
    <h2 class="section-title">Layanan Kesehatan</h2>

    <div class="services-container">
        <?php foreach ($layanan as $row): ?>
            <div class="service-card">
                <div class="service-image">
                    <img src="<?= base_url('img/'.$row['gambar']) ?>" alt="<?= $row['nama_layanan'] ?>">
                </div>

                <div class="service-title">
                    <?= strtoupper($row['nama_layanan']) ?>
                </div>

                <p class="service-desc">
                    <?= $row['deskripsi'] ?>
                </p>

                <a href="#" class="btn-detail">detail</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<style>
body {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ffffff 30%, #dff3ff 40%, #c8e9f9 100%);
}

/* ===== Judul bagian layanan ===== */
.section-title {
    text-align: left;
    font-size: 19px;
    font-weight: 300;       /* lebih tipis */
    color: #0D3B66;
    margin-top: 25px;
    margin-left: 80px;
    margin-bottom: 10px;
    letter-spacing: 0.5px;  /* jarak antar huruf sedikit longgar */
}


/* ===== Container layanan ===== */
.services-container {
    display: flex;
    gap: 60px;
    justify-content: center;
    flex-wrap: wrap;
    padding: 20px 60px 80px;
    background: transparent;
}

/* ===== Kartu layanan ===== */
.service-card {
    width: 260px;
    background: transparent;
    border-radius: 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    text-align: center;
    padding: 0 0 25px;
    overflow: hidden;
    position: relative;
    transition: 0.3s;
}

.service-card:hover {
    transform: translateY(-5px);
}

/* ===== Gambar ===== */
.service-image img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
}

/* ===== Nama layanan ===== */
.service-title {
    background: #0D3B66;
    color: #fff;
    font-size: 20px;
    font-weight: bold;
    padding: 10px 0;
    border-radius: 50px;
    width: 80%;
    margin: -25px auto 10px;
    position: relative;
    z-index: 2;
}

/* ===== Deskripsi ===== */
.service-desc {
        background: transparent; /* 🔹 biru muda lembut */
        padding: 15px;
        font-size: 14px;
        color: #333;
        border-radius: 15px;
        width: 85%;
        margin: 0 auto 20px;
        line-height: 1.5;
}


/* ===== Tombol detail ===== */
.btn-detail {
    display: inline-block;
    font-size: 15px;
    padding: 10px 25px;
    background: #EAF2FF;
    color: #0D3B66;
    text-decoration: none;
    border-radius: 30px;
    transition: 0.3s;
}

.btn-detail:hover {
    background: #0D3B66;
    color: #fff;
}
</style>
