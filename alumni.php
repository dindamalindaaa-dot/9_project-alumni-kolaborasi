<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alumni | Sistem Data Alumni</title>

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
                <h1 class="page-title">Data Alumni</h1>
                <p class="page-subtitle">Kelola data alumni, cari nama, dan filter berdasarkan tahun lulus.</p>
            </div>
            <a href="tambah-alumni.html" class="btn btn-main">
                <i class="bi bi-plus-circle me-2"></i>Tambah Alumni
            </a>
        </div>

        <section class="filter-box">
            <form action="#" method="get">
                <div class="row g-3">
                    <div class="col-lg-4">
                        <label class="form-label">Pencarian Nama</label>
                        <input type="text" class="form-control" placeholder="Cari nama alumni">
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label">Tahun Lulus</label>
                        <select class="form-select">
                            <option value="">Semua Tahun</option>
                            <option>2024</option>
                            <option>2023</option>
                            <option>2022</option>
                            <option>2021</option>
                        </select>
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label">Status Pekerjaan</label>
                        <select class="form-select">
                            <option value="">Semua Status</option>
                            <option>Bekerja</option>
                            <option>Wirausaha</option>
                            <option>Studi Lanjut</option>
                            <option>Belum Bekerja</option>
                        </select>
                    </div>

                    <div class="col-lg-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-main w-100">
                            <i class="bi bi-funnel me-2"></i>Filter
                        </button>
                    </div>
                </div>
            </form>
        </section>

        <section class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h2 class="card-heading mb-0">Daftar Alumni</h2>
                <span class="text-muted small">Menampilkan 4 data alumni</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Alumni</th>
                            <th>Prodi</th>
                            <th>Tahun Lulus</th>
                            <th>IPK</th>
                            <th>Status</th>
                            <th>No HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>190101001</td>
                            <td>
                                <strong>Ahmad Fauzan</strong>
                                <div class="text-muted small">fauzan@example.com</div>
                            </td>
                            <td>Pendidikan Teknologi Informasi</td>
                            <td>2023</td>
                            <td>3.65</td>
                            <td><span class="badge-status badge-bekerja">Bekerja</span></td>
                            <td>081234567890</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="edit-alumni.html" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="hapus-alumni.html" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>190101002</td>
                            <td>
                                <strong>Nurul Aulia</strong>
                                <div class="text-muted small">nurul@example.com</div>
                            </td>
                            <td>Pendidikan Teknologi Informasi</td>
                            <td>2023</td>
                            <td>3.81</td>
                            <td><span class="badge-status badge-studi">Studi Lanjut</span></td>
                            <td>082345678901</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="edit-alumni.html" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="hapus-alumni.html" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>180101003</td>
                            <td>
                                <strong>Rahmat Hidayat</strong>
                                <div class="text-muted small">rahmat@example.com</div>
                            </td>
                            <td>Pendidikan Teknologi Informasi</td>
                            <td>2022</td>
                            <td>3.42</td>
                            <td><span class="badge-status badge-wirausaha">Wirausaha</span></td>
                            <td>083456789012</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="edit-alumni.html" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="hapus-alumni.html" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>4</td>
                            <td>200101004</td>
                            <td>
                                <strong>Siti Rahma</strong>
                                <div class="text-muted small">siti@example.com</div>
                            </td>
                            <td>Pendidikan Teknologi Informasi</td>
                            <td>2024</td>
                            <td>3.72</td>
                            <td><span class="badge-status badge-belum">Belum Bekerja</span></td>
                            <td>084567890123</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="edit-alumni.html" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="hapus-alumni.html" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <p class="footer-note">Sistem Pengelolaan Data Alumni</p>
    </main>

</div>

</body>
</html>