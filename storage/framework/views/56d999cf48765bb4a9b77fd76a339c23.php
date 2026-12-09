<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Website PPLG</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: white;
}

/* NAVBAR */
header {
    background: #d51ce5;
    height: 48px;
    display: flex;
    justify-content: space-around;
    align-items: center;
}

nav {
    width: 100%;
    display: flex;
    justify-content: space-around;
}

nav a {
    color: white;
    text-decoration: none;
    font-size: 13px;
    cursor: pointer;
}

nav a:hover {
    color: yellow;
}

/* PEMISAH HALAMAN */
.halaman {
    display: none;
    min-height: 550px;
}

.halaman.aktif {
    display: block;
}

/* DASHBOARD */
#dashboard {
    padding: 20px 4px 45px;
}

.dashboard-box {
    background: #202e78;
    color: white;
    padding: 30px;
    border-radius: 15px;
    min-height: 400px;
}

.logo {
    float: left;
    font-size: 75px;
    font-weight: bold;
    color: #10b5a7;
    margin-right: 30px;
    margin-top: 5px;
}

.dashboard-box h2 {
    font-size: 15px;
    margin-bottom: 15px;
}

.dashboard-box h3 {
    font-size: 16px;
    margin-top: 30px;
    margin-bottom: 12px;
}

.dashboard-box p,
.dashboard-box li {
    font-size: 11px;
    line-height: 1.8;
}

.dashboard-box ul {
    margin-left: 20px;
}

/* DATA GURU */
#guru {
    background: #13b5d2;
    padding: 25px 8px;
}

.judul-guru {
    color: white;
    text-align: center;
    margin-bottom: 20px;
    font-size: 23px;
}

.guru-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.guru-card {
    background: #ddd;
    border-radius: 12px;
    text-align: center;
    padding: 20px 10px;
    min-height: 145px;
}

.avatar {
    font-size: 38px;
    margin-bottom: 10px;
}

.guru-card h3 {
    font-size: 13px;
    margin-bottom: 8px;
}

.guru-card p {
    font-size: 10px;
    line-height: 1.7;
}

/* PROFIL */
#profil {
    padding: 20px;
}

.profil-box {
    max-width: 750px;
    margin: auto;
}

.profil-card {
    background: #96abc9;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
    margin-bottom: 20px;
}

.profil-card .avatar {
    font-size: 45px;
}

.profil-card h3 {
    font-size: 16px;
    margin-bottom: 5px;
}

.profil-card p {
    font-size: 12px;
    margin: 8px;
}

.keahlian {
    display: flex;
    justify-content: space-around;
    margin-top: 20px;
    font-size: 12px;
}

.contact {
    background: #96abc9;
    padding: 25px;
    border-radius: 10px;
}

.contact h3 {
    margin-bottom: 20px;
}

.contact label {
    font-size: 12px;
}

.contact input,
.contact textarea {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
    border: none;
}

.contact textarea {
    height: 100px;
}

.contact button {
    background: white;
    padding: 8px 20px;
    border: none;
    cursor: pointer;
}

/* FOOTER */
footer {
    background: black;
    color: white;
    text-align: center;
    padding: 12px;
    font-size: 11px;
}

/* RESPONSIVE */
@media (max-width: 600px) {
    .guru-container {
        grid-template-columns: repeat(2, 1fr);
    }

    .keahlian {
        flex-direction: column;
        gap: 15px;
    }

    .dashboard-box {
        padding: 20px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<header>
    <nav>
        <a onclick="bukaHalaman('dashboard')">DASHBOARD</a>
        <a onclick="bukaHalaman('guru')">GURU</a>
        <a onclick="bukaHalaman('profil')">PROFIL</a>
    </nav>
</header>


<!-- HALAMAN DASHBOARD -->
<section id="dashboard" class="halaman aktif">

    <div class="dashboard-box">

        <div class="logo">P</div>

        <h2>PENGEMBANGAN PERANGKAT LUNAK DAN GIM</h2>

        <p>Nama Jurusan: PPLG</p>
        <p>Jenjang: SMK</p>
        <p>Bidang: Teknologi Informasi</p>
        <p>Program Keahlian: PPLG</p>

        <h3>Tentang Jurusan</h3>

        <p>
            Pengembangan Perangkat Lunak dan Gim merupakan jurusan
            di Sekolah Menengah Kejuruan yang mempelajari
            pembuatan aplikasi, website, perangkat lunak,
            dan pengembangan gim.
        </p>

        <h3>Materi yang Dipelajari</h3>

        <ul>
            <li>Pemrograman berbasis web</li>
            <li>HTML dan CSS</li>
            <li>JavaScript</li>
            <li>Database</li>
            <li>Pengembangan aplikasi</li>
            <li>Desain antarmuka</li>
        </ul>

    </div>

</section>


<!-- HALAMAN DATA GURU -->
<section id="guru" class="halaman">

    <h2 class="judul-guru">Guru</h2>

    <div class="guru-container">

        <div class="guru-card">
            <div class="avatar">🤓</div>
            <h3>pak bintang</h3>
            <p>Guru PPLG</p>
            <p>Laravel</p>
        </div>

        <div class="guru-card">
            <div class="avatar">🤓</div>
            <h3>pak andi</h3>
            <p>Guru PPLG</p>
            <p>Figma</p>
        </div>

        <div class="guru-card">
            <div class="avatar">🤓</div>
            <h3>pak deni</h3>
            <p>Guru PPLG</p>
            <p>Basis Data</p>
        </div>

        <div class="guru-card">
            <div class="avatar">🤓</div>
            <h3>pak adi</h3>
            <p>Guru PPLG</p>
            <p>CSS</p>
        </div>

        <div class="guru-card">
            <div class="avatar">🤓</div>
            <h3>bu suminar</h3>
            <p>Guru PPLG</p>
            <p>BRD</p>
        </div>

        <div class="guru-card">
            <div class="avatar">🤓</div>
            <h3>bu lisye</h3>
            <p>Guru PPLG</p>
            <p>Game/aplikasi</p>
        </div>

    </div>

</section>


<!-- HALAMAN PROFIL -->
<section id="profil" class="halaman">

    <div class="profil-box">

        <div class="profil-card">

            <div class="avatar">🤓</div>

            <h3>AHMADUL HADI</h3>
            <p>XI PPLG 1</p>
            <p>Web Developer</p>
            <p>SMK Negeri 4 Tasikmalaya</p>

            <hr>

            <div class="keahlian">

                <div>
                    <b>KEAHLIAN :</b>
                    <p>HTML</p>
                    <p>JavaScript</p>
                </div>

                <div>
                    <b>Pengalaman :</b>
                    <p>Mengerti</p>
                    <p>Desain Website</p>
                </div>

            </div>

        </div>

        <div class="contact">

            <h3>Contact Me</h3>

            <form onsubmit="kirimPesan(event)">

                <label>Email:</label>
                <input type="email"
                       placeholder="Masukkan email"
                       required>

                <label>Pesan:</label>
                <textarea placeholder="Tulis pesan..."
                          required></textarea>

                <button type="submit">Kirim</button>

            </form>

        </div>

    </div>

</section>


<!-- FOOTER -->
<footer>
    © 2026 WEBSITE PPLG. ALL RIGHTS RESERVED.
</footer>


<!-- JAVASCRIPT -->
<script>

// PINDAH HALAMAN
function bukaHalaman(id) {

    let halaman = document.querySelectorAll('.halaman');

    halaman.forEach(function(item) {
        item.classList.remove('aktif');
    });

    document.getElementById(id).classList.add('aktif');

    window.scrollTo(0, 0);
}

// FORM CONTACT
function kirimPesan(event) {

    event.preventDefault();

    alert("Pesan berhasil dikirim!");

    event.target.reset();
}

</script>

</body>
</html>
<?php /**PATH C:\laragon\www\hadiii-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>