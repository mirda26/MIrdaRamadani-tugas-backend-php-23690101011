<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Mirda Ramadani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <div class="judul">
    <h1>Portofolio Mirda Ramadani</h1>
    <p>Hidup hanya sekali, jadi pergunakan dengan baik. Jadilah orang yang berguna untuk orang lain namun bukan untuk dimanfaatkan.</p>
    </div>

  <nav>
    <ul>
        <li><a href="#tentang">Tentang Saya</a></li>
        <li><a href="#keahlian">Keahlian</a></li>
        <li><a href="#proyek">Proyek</a></li>
        <li><a href="#kontak">Kontak</a></li>
    </ul>
  </nav>
  </header>

  <main>

    <section id="tentang">
    <div class="tentang-container">
        <div class="foto">
        <img src="Mirda_Ramadani.jpg" alt="Mirda Ramadani">
         </div>

    <div class="deskripsi">
        <h2>Tentang Saya</h2>
        <p>Hai, Perkenalkan nama saya Mirda Ramadani biasanya teman-teman memanggil saya dengan nama Mirda, Saya lahir di Salapanrenge, Kel. Otting, Kec. Tellu Siattinge, Kab. Bone, hari rabu, tepatnya pada tanggal 26 Oktober 2005. Saya merupakan salah satu mahasiswi di Universitas Muhammadiyah Bone, Prodi Teknologi Pendidikan, sekarang saya sudah di semester 5, yapp tentunya bukan hal yang mudah untuk sampai di semester ini, namun ada orang tua yang menjadi alasan kenapa saya harus bisa menjalani semua ini.</p>
    </div>

    <div class="info-box">
        <h3>Informasi Pribadi</h3>
        <ul>
            <li>Nama: Mirda Ramadani</li>
            <li>Alamat: Salapanrenge, Kel. Otting, Kec. Tellu Siattinge, Kab. Bone</li>
            <li>Pendidikan: Universitas Muhammadiyah Bone</li>
        </ul>
    </div>

     <div class="info-box">
        <h3>Media Sosial</h3>
        <ul>
            <li><a href="https://www.instagram.com/mirda.ramadani" target="_blank">Instagram</a></li>
            <li><a href="https://x.com/26_Mirda" target="_blank">Twitter</a></li>
        </ul>
    </div>
    </section>

    <section id="keahlian">
        <h2>Keahlian</h2>
        <div class="keahlian-container">
            <div class="card">Bermain Bulu Tangkis</div>
            <div class="card">Mengedit Video</div>
            <div class="card">Mengedit Foto</div>
        </div>
    </section>

    <section id="proyek">
    <h2>Proyek</h2>
    <p>Saya pernah membuat fan-art dan sering mengedit video.</p>
    <img src="Contoh_Fan-Art.jpeg" alt="Gambar Fan-Art" style="width:200px; height: 300px;">
    </section>

    <section id="interaktif">
        <h2>Fitur Interaktif</h2>

        <button id="btnTema">Ubah Tema</button>
        <button id="btnSapa">Sapa Saya</button>

        <p id="hasilSapa" style="margin-top: 10px; font-weight: bold;"></p>
    </section>

    <section id="kontak-form" style="padding: 1.5rem; background-color: #cdfffb; margin: 1.5rem auto; border-radius: 15px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; margin-bottom: 1rem;">Hubungi Saya</h2>
        <form action="process.php" method="POST" style="display: flex; flex-direction: column; gap: 1rem; max-width: 600px; margin: 0 auto;">
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <label for="name" style="font-weight: bold;">Nama:</label>
                <input type="text" id="name" name="name" placeholder="Minimal 3 karakter" required style="padding: 0.8rem; border-radius: 8px; border: 1px solid #ccc;">
            </div>
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <label for="message" style="font-weight: bold;">Pesan:</label>
                <textarea id="message" name="message" rows="4" placeholder="Minimal 10 karakter" required style="padding: 0.8rem; border-radius: 8px; border: 1px solid #ccc;"></textarea>
            </div>
            <button type="submit" style="background-color: #81bcc7; color: white; border: none; padding: 0.8rem; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s;">
                Kirim Pesan
            </button>
        </form>
    </section>
  </main>

  <footer id="kontak">
    <div class="kiri">
        <h3>Kontak:<a href="mailto:mirdaramadani26@gmail.com">mirdaramadani26@gmail.com</a></h3>
    </div>
    <div class="kanan">
        <p>&copy; 2025 Mirda Ramadani. Semua Hak Dilindungi.</p>
    </div>
  </footer>
  <script src="script.js"></script>
</body>
</html>