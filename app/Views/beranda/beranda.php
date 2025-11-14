<div class="beranda-container">
    <!-- sisi kiri gambar -->
    <div class="beranda-kiri">
        <img src="<?= base_url('img/beranda.jpeg') ?>" alt="Klinik Kesehatan Utama" class="gambar-klinik">
    </div>

    <!-- sisi kanan teks tanpa lingkaran -->
    <div class="beranda-kanan">
        <h2 class="judul-klinik">KLINIK KESEHATAN UTAMA</h2>
        <p class="motto">"Melayani dengan sepenuh hati"</p>

        <div class="jam">
            <p><strong>Jam Operasional:</strong><br>
            Senin – Minggu: 07.00 – 22.00 <br>
            ☎ (021) 555-1234 | 📱 0812-3456-7890</p>
        </div>

        <div class="fasilitas">
            <h3>Fasilitas & Pelayanan:</h3>
            <ul>
                <li>Dokter Umum</li>
                <li>Dokter Gigi</li>
                <li>Apotek</li>
                <li>Ruang Tunggu</li>
                <li>Ambulance</li>
                <li>Buka 24 Jam</li>
                <li>Laboratorium</li>
                <li>Rawat Inap</li>
                <li>IGD 24 Jam</li>
            </ul>
        </div>

        
    </div>
</div>

<style>
body {
    background: linear-gradient(135deg, #ffffff 30%, #dff3ff 40%, #c8e9f9 100%);
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
}

/* container utama */
.beranda-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 60px 100px;
    gap: 50px;
}

/* sisi kiri gambar */
.beranda-kiri {
    flex: 1;
    display: flex;
    justify-content: flex-start;
}

.gambar-klinik {
    width: 550px;
    height: auto;
    border-radius: 0 200px 200px 0;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

/* sisi kanan teks (tanpa lingkaran) */
.beranda-kanan {
    flex: 1.2;
    color: #437193;
}

.judul-klinik {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 10px;
}

.motto {
    font-style: italic;
    margin-bottom: 20px;
    color: #084b81;
}

/* jam operasional */
.jam p {
    
    font-size: 15px;
    
    padding: 12px 18px;
   
}

/* fasilitas */
.fasilitas {
    margin-top: 25px;
}

.fasilitas h3 {
    font-size: 18px;
    margin-bottom: 10px;
}

.fasilitas ul {
    columns: 3;
   
    padding: 0;
    margin: 0;
    line-height: 1.8;
}

/* ikon sosmed */
.ikon-sosmed {
    margin-top: 25px;
}

.ikon-sosmed p {
    font-weight: 600;
}

.ikon-sosmed i {
    font-size: 20px;
    margin: 0 10px;
    color: #0A3D62;
    transition: 0.3s;
}

.ikon-sosmed i:hover {
    color: #007bff;
}
</style>
