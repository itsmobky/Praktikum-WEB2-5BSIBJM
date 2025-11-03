<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Akhmad Rizky Susanto</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: radial-gradient(circle at top, #0a0a1a, #000000);
            color: #e0e0ff;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 0.5px;
        }

        h1,
        h5 {
            text-shadow: 0 0 10px #f0f, 0 0 20px #0ff;
        }

        .card {
            background: rgba(10, 10, 30, 0.9);
            border: 2px solid #0ff;
            box-shadow: 0 0 25px #0ff, 0 0 60px #f0f inset;
            border-radius: 15px;
        }

        .card-header {
            background: linear-gradient(90deg, #0ff, #f0f);
            border-bottom: 2px solid #0ff;
            color: #000;
            font-weight: 700;
        }

        .table {
            color: #fff;
        }

        thead {
            background: linear-gradient(90deg, #ff00ff, #00ffff);
            color: #000;
            text-transform: uppercase;
        }

        tbody tr {
            background-color: rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease-in-out;
        }

        tbody tr:hover {
            background-color: rgba(0, 255, 255, 0.2);
            box-shadow: 0 0 10px #0ff;
        }

        footer {
            margin-top: 40px;
            text-shadow: 0 0 10px #0ff;
            font-size: 14px;
        }

        .neon-border {
            border: 1px solid #0ff;
            box-shadow: 0 0 15px #0ff, 0 0 30px #f0f;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="text-center mb-4">
            <h1 class="fw-bold text-uppercase">Selamat Datang di Web Mahasiswa</h1>
            <h5>Akhmad Rizky Susanto - 2310020078</h5>
        </div>

        <div class="card neon-border">
            <div class="card-header text-center">
                <h5 class="mb-0">📡 Daftar Mahasiswa</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered align-middle text-center">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($mahasiswa as $row) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row->NIM ?></td>
                                <td><?php echo $row->nama_mhs ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <footer class="text-center mt-5 text-info">
            <small>© 2025 Akhmad Rizky Susanto | Web Interface ⚙</small>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>