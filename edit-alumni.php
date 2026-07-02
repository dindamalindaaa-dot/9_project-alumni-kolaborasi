<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alumni | Sistem Data Alumni</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="app-wrapper">

    <aside class="sidebar">
        <div class="brand-box">
            <div class="brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div>
                <p class="brand-title">Alumni App</p>
                <p class="brand-subtitle">Sistem Data Alumni</p>
            </div>
        </div>

        <p class="menu-label">Menu Utama</p>
        <ul class="sidebar-menu">
            <li>
                <a href="dashboard.php" class="active">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="alumni.php">
                    <i class="bi bi-people-fill"></i> Data Alumni
                </a>
            </li>
            <li>
                <a href="tambah-alumni.php">
                    <i class="bi bi-person-plus-fill"></i> Tambah Alumni
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </a>
            </li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <div>
                <h1 class="page-title">Edit Alumni</h1>
                <p class="page-subtitle">Perbarui data alumni yang sudah tersimpan.</p>
            </div>
            <a href="alumni.html" class="btn btn-soft">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <section class="content-card">
            <h2 class="card-heading">Form Edit Data Alumni</h2>

            <form action="alumni.html" method="get">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">NIM</label>
                        <input type="text" class="form-control" value="190101001">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" value="Ahmad Fauzan">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jenis Kelamin</label>
                        <select class="form-select">
                            <option selected>Laki-laki</option>
                            <option>Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" class="form-control" value="Banda Aceh">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" value="2001-04-12">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Program Studi</label>
                        <input type="text" class="form-control" value="Pendidikan Teknologi Informasi">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Fakultas</label>
                        <input type="text" class="form-control" value="Tarbiyah dan Keguruan">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tahun Masuk</label>
                        <input type="number" class="form-control" value="2019">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tahun Lulus</label>
                        <input type="number" class="form-control" value="2023">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">IPK</label>
                        <input type="number" step="0.01" class="form-control" value="3.65">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Status Pekerjaan</label>
                        <select class="form-select">
                            <option selected>Bekerja</option>
                            <option>Wirausaha</option>
                            <option>Studi Lanjut</option>
                            <option>Belum Bekerja</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="fauzan@example.com">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">No HP</label>
                        <input type="text" class="form-control" value="081234567890">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" rows="3">Banda Aceh</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 flex-wrap">
                    <a href="alumni.html" class="btn btn-soft">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-main">
                        <i class="bi bi-save me-2"></i>Update Data
                    </button>
                </div>
            </form>
        </section>

        <p class="footer-note">Sistem Pengelolaan Data Alumni</p>
    </main>

</div>

</body>
</html>