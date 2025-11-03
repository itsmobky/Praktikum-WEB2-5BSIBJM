<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Akhmad Rizky Susanto - 2310020078</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            color: #1a365d;
            font-size: 2rem;
            font-weight: 600;
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .btn-primary {
            background: #1a365d;
            border-color: #1a365d;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background: #2c5282;
            border-color: #2c5282;
        }

        .btn-secondary {
            background: #e2e8f0;
            border-color: #e2e8f0;
            color: #333;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 500;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
            border-color: #cbd5e1;
        }

        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }

        .card-header {
            background: #1a365d;
            color: #fff;
            padding: 15px;
            border-radius: 8px 8px 0 0;
        }

        .table {
            margin: 0;
        }

        th {
            background: #f8f9fa;
            color: #333;
            font-weight: 500;
            border: none;
        }

        td {
            border: none;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .footer {
            text-align: center;
            color: #666;
            font-size: 0.875rem;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .header-section {
                flex-direction: column;
                text-align: center;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
                max-width: 250px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header-section">
            <div>
                <h1>Data Mahasiswa</h1>
                <p class="subtitle">Oleh Akhmad Rizky Susanto - 2310020078</p>
            </div>
            <div>
                <a href="<?php echo site_url('mahasiswa/tambah'); ?>" class="btn btn-primary me-2">Tambah Data</a>
                <a href="<?php echo site_url('mahasiswa/print'); ?>" class="btn btn-secondary">Print</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Daftar Mahasiswa (<?php echo count($mahasiswa); ?> records)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Program Studi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            if (!empty($mahasiswa)): foreach ($mahasiswa as $row): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo htmlspecialchars($row->nim ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($row->nama_mhs ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($row->nama_prodi ?? '-'); ?></td>
                                        <td>
                                            <a href="<?php echo site_url('mahasiswa/edit/' . $row->id_mahasiswa); ?>" class="btn btn-sm btn-primary">Edit</a>
                                        </td>
                                    </tr>
                                <?php endforeach;
                            else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada data.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="footer">
            &copy; 2025 Akhmad Rizky Susanto - Data Mahasiswa System
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>