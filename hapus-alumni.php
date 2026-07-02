<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Alumni | Sistem Data Alumni</title>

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
                <h1 class="page-title">Hapus Data Alumni</h1>
                <p class="page-subtitle">Pastikan data yang akan dihapus sudah benar.</p>
            </div>
            <a href="alumni.html" class="btn btn-soft">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <section class="content-card">
            <div class="empty-state">
                <div class="stat-icon bg-warning-soft mx-auto">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>

                <h2 class="fw-bold mb-3">Konfirmasi Hapus Data</h2>
                <p class="text-muted mb-4">
                    Apakah Anda yakin ingin menghapus data alumni berikut?
                </p>

                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <tbody>
                            <tr>
                                <th class="bg-light" style="width: 220px;">NIM</th>
                                <td>190101001</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nama Alumni</th>
                                <td>Ahmad Fauzan</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Program Studi</th>
                                <td>Pendidikan Teknologi Informasi</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tahun Lulus</th>
                                <td>2023</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Status Pekerjaan</th>
                                <td><span class="badge-status badge-bekerja">Bekerja</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="alumni.html" class="btn btn-soft">
                        Batal
                    </a>
                    <a href="alumni.html" class="btn btn-danger rounded-3 px-4">
                        <i class="bi bi-trash me-2"></i>Hapus Data
                    </a>
                </div>
            </div>
        </section>

        <p class="footer-note">Sistem Pengelolaan Data Alumni</p>
    </main>

</div>

</body>
</html>