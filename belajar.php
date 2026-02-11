<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Data Mahasiswa</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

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
            padding: 12px 30px;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }

        .dashboard-icon {
            font-size: 50px;
            color: #0d6efd;
            margin-bottom: 15px;
        }

        .card-footer {
            background-color: #f8f9fa;
            border-radius: 0 0 18px 18px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h3 class="mb-0">Dashboard Data Mahasiswa</h3>
                </div>

                <div class="card-body text-center">
                    <i class="fas fa-user-graduate dashboard-icon"></i>

                    <p class="text-muted mb-4">
                        Silakan pilih menu untuk mengelola data mahasiswa
                    </p>

                    <a href="form.php" class="btn btn-success btn-custom mr-3">
                        <i class="fas fa-plus-circle"></i> Tambah Data
                    </a>

                    <a href="tabel.php" class="btn btn-primary btn-custom">
                        <i class="fas fa-table"></i> Lihat Data
                    </a>
                </div>

                <div class="card-footer text-center text-muted">
                    © 2026 • Tugas Workshop Sistem Informasi
                </div>
            </div>

        </div>
    </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>