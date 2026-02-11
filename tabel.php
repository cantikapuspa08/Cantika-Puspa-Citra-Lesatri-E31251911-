<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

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

        .table th, .table td {
            vertical-align: middle;
        }

        .btn-custom {
            border-radius: 30px;
            padding: 10px 22px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }
    </style>
</head>

<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-table"></i> Data Mahasiswa
                    </h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Program Studi</th>
                                    <th>NIM</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">1</td>
                                    <td>Cantika Puspa Citra Lestari</td>
                                    <td>Manajemen Informatika</td>
                                    <td>E31251911</td>
                                </tr>
                                <tr>
                                    <td class="text-center">2</td>
                                    <td>Tegar Zaind Sagali</td>
                                    <td>Manajemen Informatika</td>
                                    <td>E31252416</td>
                                </tr>
                                <tr>
                                    <td class="text-center">3</td>
                                    <td>Nency Elvaretta Ardelia</td>
                                    <td>Manajemen Informatika</td>
                                    <td>E31251934</td>
                                </tr>
                                <tr>
                                    <td class="text-center">4</td>
                                    <td>Naurah Revalicia Jihan Anlisty</td>
                                    <td>Manajemen Informatika</td>
                                    <td>E31252776</td>
                                </tr>
                                <tr>
                                    <td class="text-center">5</td>
                                    <td>Diva Fidhelya Ariyani</td>
                                    <td>Manajemen Informatika</td>
                                    <td>E31252459</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 d-flex justify-content-between flex-wrap gap-2">
                        <a href="form.php" class="btn btn-success btn-custom">
                            <i class="fas fa-plus-circle"></i> Input Data
                        </a>

                        <a href="belajar.php" class="btn btn-outline-primary btn-custom">
                            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
