<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Data Mahasiswa</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #eef2f7, #dbeafe);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        .card {
            border-radius: 18px;
            border: none;
        }

        .card-header {
            border-radius: 18px 18px 0 0;
        }

        .btn-custom {
            border-radius: 30px;
            padding: 10px 25px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }

        .form-control, .form-select {
            border-radius: 12px;
        }
    </style>
</head>

<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-user-edit"></i> Form Input Data Mahasiswa
                    </h4>
                </div>

                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Nama Mahasiswa</label>
                            <input type="text" class="form-control" name="nama" placeholder="Masukkan nama mahasiswa" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NIM Mahasiswa</label>
                            <input type="text" class="form-control" name="nim" placeholder="Masukkan NIM" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Program Studi</label>
                            <select class="form-select" name="prodi" required>
                                <option value="">-- Pilih Program Studi --</option>
                                <option>Teknik Informatika</option>
                                <option>Sistem Informasi</option>
                                <option>Manajemen Informatika</option>
                                <option>Teknik Komputer</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-secondary btn-custom">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary btn-custom">
                                <i class="fas fa-save"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-4 text-center">
                <a href="belajar.php" class="btn btn-outline-primary btn-custom">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>

            <!-- Output PHP -->
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nama   = $_POST['nama'];
                $nim    = $_POST['nim'];
                $prodi  = $_POST['prodi'];
                $alamat = $_POST['alamat'];

                echo "
                <div class='alert alert-success mt-4 shadow-sm'>
                    <h5 class='mb-3'><i class='fas fa-check-circle'></i> Data Mahasiswa Berhasil Disimpan</h5>
                    <ul class='mb-0'>
                        <li><strong>Nama:</strong> $nama</li>
                        <li><strong>NIM:</strong> $nim</li>
                        <li><strong>Program Studi:</strong> $prodi</li>
                        <li><strong>Alamat:</strong> $alamat</li>
                    </ul>
                </div>";
            }
            ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
